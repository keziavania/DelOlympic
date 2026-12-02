<?php

namespace App\Http\Controllers;

use App\Models\CompetitionRegistration;
use App\Models\User;
use App\Notifications\ParticipantVerificationNotification;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PenyelenggaraRegistrationController extends Controller
{
    /**
     * Daftar pendaftaran peserta pada seluruh lomba milik penyelenggara.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        [
            'competitions' => $competitions,
            'selectedCompetition' => $selectedCompetition,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'baseQuery' => $baseQuery,
            'query' => $query,
        ] = $this->buildFilteredQuery($request, $user);

        $counts = [
            'semua' => (clone $baseQuery)->count(),
            'menunggu_verifikasi' => (clone $baseQuery)->where('status', 'menunggu_verifikasi')->count(),
            'menunggu_pembayaran' => (clone $baseQuery)->where('status', 'menunggu_pembayaran')->count(),
            'revisi' => (clone $baseQuery)->where('status', 'revisi')->count(),
            'terverifikasi' => (clone $baseQuery)->where('status', 'terverifikasi')->count(),
            'ditolak' => (clone $baseQuery)->where('status', 'ditolak')->count(),
        ];

        $registrations = $query->paginate(12)->withQueryString();

        return view('penyelenggara.participants.index', [
            'user' => $user,
            'competitions' => $competitions,
            'registrations' => $registrations,
            'competitionSlug' => $selectedCompetition?->slug ?? 'semua',
            'statusFilter' => $statusFilter,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    /**
     * Ekspor daftar pendaftaran peserta terfilter ke format CSV (kompatibel Excel).
     */
    public function export(Request $request): StreamedResponse
    {
        /** @var User $user */
        $user = Auth::user();
        ['query' => $query] = $this->buildFilteredQuery($request, $user);

        $registrations = $query->get();
        $filename = 'rekap-peserta-delolympic-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($registrations): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar karakter terbaca rapi saat dibuka di Microsoft Excel Windows
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No. Registrasi',
                'Lomba',
                'Cabang',
                'Nama Tim',
                'Anggota Tim',
                'Nama Peserta',
                'Email',
                'No. WhatsApp',
                'NISN',
                'Jenis Kelamin',
                'Asal Sekolah',
                'Jenjang',
                'Kelas',
                'Kota/Kabupaten',
                'Provinsi',
                'Status Pendaftaran',
                'Waktu Daftar',
                'Waktu Verifikasi',
                'Hasil / Juara',
                'Nilai',
                'Kode Sertifikat',
            ]);

            foreach ($registrations as $reg) {
                $membersText = collect($reg->team_members ?? [])
                    ->map(fn (array $m): string => trim(($m['name'] ?? '').(! empty($m['nisn']) ? ' ('.$m['nisn'].')' : '')))
                    ->filter()
                    ->implode('; ');

                fputcsv($handle, [
                    $reg->registration_number,
                    $reg->competition?->short_title ?? '',
                    $reg->branch ?? '',
                    $reg->team_name ?? '',
                    $membersText,
                    $reg->user?->name ?? '',
                    $reg->user?->email ?? '',
                    $reg->user?->phone ?? '',
                    $reg->user?->nisn ?? '',
                    $reg->user?->gender ?? '',
                    $reg->user?->school_name ?? '',
                    $reg->user?->education_level ?? '',
                    $reg->user?->grade ?? '',
                    $reg->user?->city ?? '',
                    $reg->user?->province ?? '',
                    $reg->statusLabel(),
                    $reg->created_at?->format('Y-m-d H:i') ?? '',
                    $reg->verified_at?->format('Y-m-d H:i') ?? '',
                    $reg->result_status ? $reg->resultLabel() : '',
                    $reg->score !== null ? number_format((float) $reg->score, 2, '.', '') : '',
                    $reg->certificate_code ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Bangun query daftar pendaftaran peserta yang difilter berdasarkan lomba, status, dan pencarian.
     *
     * @return array<string, mixed>
     */
    private function buildFilteredQuery(Request $request, User $user): array
    {
        $competitions = $user->competitions()
            ->orderBy('title')
            ->get(['id', 'slug', 'short_title', 'title']);

        $competitionSlug = (string) $request->query('lomba', 'semua');
        $statusFilter = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $allowedStatuses = [
            'menunggu_verifikasi',
            'menunggu_pembayaran',
            'revisi',
            'terverifikasi',
            'ditolak',
        ];

        $selectedCompetition = $competitionSlug !== 'semua'
            ? $competitions->firstWhere('slug', $competitionSlug)
            : null;

        $baseQuery = CompetitionRegistration::query()
            ->whereHas('competition', function ($query) use ($user, $selectedCompetition): void {
                $query->where('user_id', $user->id);

                if ($selectedCompetition !== null) {
                    $query->where('id', $selectedCompetition->id);
                }
            });

        $query = (clone $baseQuery)
            ->with(['user', 'competition'])
            ->orderByRaw("CASE
                WHEN status = 'menunggu_verifikasi' THEN 0
                WHEN status = 'revisi' THEN 1
                WHEN status = 'menunggu_pembayaran' THEN 2
                WHEN status = 'terverifikasi' THEN 3
                ELSE 4
            END")
            ->latest();

        if (in_array($statusFilter, $allowedStatuses, true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('registration_number', 'like', '%'.$search.'%')
                    ->orWhere('branch', 'like', '%'.$search.'%')
                    ->orWhere('team_name', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($uq) use ($search): void {
                        $uq->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%')
                            ->orWhere('school_name', 'like', '%'.$search.'%')
                            ->orWhere('nisn', 'like', '%'.$search.'%');
                    });
            });
        }

        return [
            'competitions' => $competitions,
            'selectedCompetition' => $selectedCompetition,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'baseQuery' => $baseQuery,
            'query' => $query,
        ];
    }

    /**
     * Halaman detail verifikasi berkas & status pendaftaran peserta.
     */
    public function show(CompetitionRegistration $registration): View
    {
        $this->authorizeOwner($registration);
        $registration->load(['user', 'competition']);

        return view('penyelenggara.participants.show', [
            'user' => Auth::user(),
            'registration' => $registration,
        ]);
    }

    /**
     * Lihat atau unduh berkas yang diunggah peserta (bukti bayar, kartu pelajar, surat rekomendasi).
     */
    public function document(Request $request, CompetitionRegistration $registration, string $type): BinaryFileResponse
    {
        $this->authorizeOwner($registration);

        $path = match ($type) {
            'payment_proof' => $registration->payment_proof_path,
            'student_card' => $registration->student_card_path,
            'recommendation_letter' => $registration->recommendation_letter_path,
            default => null,
        };

        if (empty($path) || ! Storage::disk('public')->exists($path)) {
            abort(404, 'Berkas peserta tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($path);

        if ($request->boolean('download')) {
            return response()->download($fullPath, basename($fullPath));
        }

        return response()->file($fullPath);
    }

    /**
     * Terima dan verifikasi berkas serta pendaftaran peserta.
     */
    public function approve(Request $request, CompetitionRegistration $registration): RedirectResponse
    {
        $this->authorizeOwner($registration);
        $registration->load(['user', 'competition']);

        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $note = trim((string) ($validated['admin_notes'] ?? ''));
        if ($note === '') {
            $note = 'Berkas dan pembayaran Anda telah diverifikasi oleh penyelenggara. Kartu peserta ujian kini tersedia dan dapat dicetak.';
        }

        $this->applyVerificationDecision(
            registration: $registration,
            status: 'terverifikasi',
            verifiedAt: now(),
            note: $note,
            title: 'Pendaftaran & Berkas Diterima',
            message: "Selamat! Pendaftaran Anda pada {$registration->competition->short_title} ({$registration->registration_number}) telah diverifikasi dan diterima penyelenggara.",
        );

        return redirect()
            ->route('penyelenggara.participants.show', $registration)
            ->with('success', "Pendaftaran {$registration->user?->name} ({$registration->registration_number}) berhasil diverifikasi dan diterima.");
    }

    /**
     * Tolak sementara dan minta peserta memperbaiki berkas dengan alasan tertentu.
     */
    public function revise(Request $request, CompetitionRegistration $registration): RedirectResponse
    {
        $this->authorizeOwner($registration);
        $registration->load(['user', 'competition']);

        $validated = $request->validate([
            'revision_reason' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'revision_reason.required' => 'Alasan perbaikan berkas wajib diisi.',
            'revision_reason.min' => 'Alasan perbaikan minimal 5 karakter.',
            'revision_reason.max' => 'Alasan perbaikan maksimal 2000 karakter.',
        ]);

        $reason = trim($validated['revision_reason']);

        $this->applyVerificationDecision(
            registration: $registration,
            status: 'revisi',
            verifiedAt: null,
            note: $reason,
            title: 'Berkas Perlu Perbaikan',
            message: "Berkas pendaftaran Anda pada {$registration->competition->short_title} ({$registration->registration_number}) memerlukan perbaikan sebelum dapat diverifikasi.",
        );

        return redirect()
            ->route('penyelenggara.participants.show', $registration)
            ->with('success', "Permintaan perbaikan berkas untuk {$registration->user?->name} berhasil dikirim.");
    }

    /**
     * Tolak pendaftaran peserta secara penuh dengan alasan penolakan.
     */
    public function reject(Request $request, CompetitionRegistration $registration): RedirectResponse
    {
        $this->authorizeOwner($registration);
        $registration->load(['user', 'competition']);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 2000 karakter.',
        ]);

        $reason = trim($validated['rejection_reason']);

        $this->applyVerificationDecision(
            registration: $registration,
            status: 'ditolak',
            verifiedAt: null,
            note: $reason,
            title: 'Pendaftaran Lomba Ditolak',
            message: "Mohon maaf, pendaftaran Anda pada {$registration->competition->short_title} ({$registration->registration_number}) ditolak oleh penyelenggara.",
        );

        return redirect()
            ->route('penyelenggara.participants.show', $registration)
            ->with('success', "Pendaftaran {$registration->user?->name} ({$registration->registration_number}) telah ditolak.");
    }

    /**
     * Simpan nilai, capaian juara, dan terbitkan kode E-Sertifikat peserta terverifikasi.
     */
    public function updateResult(Request $request, CompetitionRegistration $registration): RedirectResponse
    {
        $this->authorizeOwner($registration);
        $registration->load(['user', 'competition']);

        if (! $registration->isVerified()) {
            return back()->with('error', 'Hasil lomba dan E-Sertifikat hanya dapat diterbitkan untuk peserta berstatus Terverifikasi.');
        }

        $validated = $request->validate([
            'result_status' => ['required', 'string', 'in:peserta,finalis,juara_3,juara_2,juara_1'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'certificate_code' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('competition_registrations', 'certificate_code')->ignore($registration->id),
            ],
        ], [
            'result_status.required' => 'Capaian hasil lomba wajib dipilih.',
            'result_status.in' => 'Pilihan capaian hasil tidak valid.',
            'score.numeric' => 'Nilai harus berupa angka.',
            'score.min' => 'Nilai minimal 0.',
            'score.max' => 'Nilai maksimal 1000.',
            'certificate_code.unique' => 'Kode sertifikat sudah digunakan oleh peserta lain.',
        ]);

        $certificateCode = trim((string) ($validated['certificate_code'] ?? ''));
        if ($certificateCode === '') {
            $prefix = strtoupper(Str::slug((string) ($registration->competition?->short_title ?: 'DEL'), ''));
            $certificateCode = 'CERT-'.$prefix.'-'.str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT).'-'.strtoupper(Str::random(4));
        }

        $score = $validated['score'] !== null && $validated['score'] !== ''
            ? round((float) $validated['score'], 2)
            : null;

        DB::transaction(function () use ($registration, $validated, $score, $certificateCode): void {
            $registration->update([
                'result_status' => $validated['result_status'],
                'score' => $score,
                'certificate_code' => $certificateCode,
            ]);

            $registration->refresh();

            if ($registration->user !== null && $registration->competition !== null) {
                $scoreText = $score !== null ? ' • Nilai: '.number_format($score, 2) : '';
                $registration->user->notify(new ParticipantVerificationNotification(
                    status: 'hasil',
                    title: 'Hasil Lomba & E-Sertifikat Tersedia',
                    message: "Hasil lomba {$registration->competition->short_title} telah diterbitkan: {$registration->resultLabel()}{$scoreText}.",
                    registrationId: $registration->id,
                    registrationNumber: $registration->registration_number,
                    competitionSlug: $registration->competition->slug,
                    competitionTitle: $registration->competition->short_title,
                    reason: "Kode Sertifikat: {$certificateCode}",
                ));
            }
        });

        return redirect()
            ->route('penyelenggara.participants.show', $registration)
            ->with('success', "Hasil lomba & kode E-Sertifikat ({$certificateCode}) untuk {$registration->user?->name} berhasil disimpan.");
    }

    /**
     * Perbarui status pendaftaran peserta secara transaksional dan kirim notifikasi ke akun peserta.
     */
    private function applyVerificationDecision(
        CompetitionRegistration $registration,
        string $status,
        ?Carbon $verifiedAt,
        string $note,
        string $title,
        string $message,
    ): void {
        DB::transaction(function () use ($registration, $status, $verifiedAt, $note, $title, $message): void {
            $registration->update([
                'status' => $status,
                'verified_at' => $verifiedAt,
                'admin_notes' => $note,
            ]);

            if ($registration->user !== null && $registration->competition !== null) {
                $registration->user->notify(new ParticipantVerificationNotification(
                    status: $status,
                    title: $title,
                    message: $message,
                    registrationId: $registration->id,
                    registrationNumber: $registration->registration_number,
                    competitionSlug: $registration->competition->slug,
                    competitionTitle: $registration->competition->short_title,
                    reason: $note,
                ));
            }
        });
    }

    /**
     * Pastikan pendaftaran berasal dari lomba milik penyelenggara yang sedang login.
     */
    private function authorizeOwner(CompetitionRegistration $registration): void
    {
        $registration->loadMissing('competition');

        abort_unless((int) $registration->competition?->user_id === (int) Auth::id(), 403);
    }
}
