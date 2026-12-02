<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AdminDecisionNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOrganizerController extends Controller
{
    /**
     * Daftar akun penyelenggara dengan filter status (menunggu, disetujui/aktif, ditolak).
     */
    public function index(Request $request): View
    {
        ['statusFilter' => $statusFilter, 'search' => $search, 'query' => $query] = $this->buildOrganizerQuery($request);

        $organizers = $query->paginate(12)->withQueryString();

        $counts = [
            'semua' => User::where('role', 'penyelenggara')->count(),
            'menunggu' => User::where('role', 'penyelenggara')->where('status_akun', 'menunggu')->count(),
            'disetujui' => User::where('role', 'penyelenggara')->where('status_akun', 'aktif')->count(),
            'ditolak' => User::where('role', 'penyelenggara')->where('status_akun', 'ditolak')->count(),
        ];

        return view('admin.organizers.index', [
            'user' => Auth::user(),
            'organizers' => $organizers,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    /**
     * Ekspor daftar akun penyelenggara terfilter ke CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        ['query' => $query] = $this->buildOrganizerQuery($request);
        $organizers = $query->get();
        $filename = 'data-penyelenggara-delolympic-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($organizers): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Nama Penanggung Jawab',
                'Jabatan',
                'Email',
                'No. Telepon',
                'Nama Institusi',
                'Jenis Lembaga',
                'Alamat Institusi',
                'Website',
                'Status Akun',
                'Tanggal Daftar',
            ]);

            foreach ($organizers as $org) {
                fputcsv($handle, [
                    $org->name,
                    $org->position ?? '',
                    $org->email,
                    $org->phone ?? $org->institution_phone ?? '',
                    $org->institution_name ?? '',
                    $org->institution_type ?? '',
                    $org->institution_address ?? '',
                    $org->institution_website ?? '',
                    $org->status_akun,
                    $org->created_at?->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildOrganizerQuery(Request $request): array
    {
        $statusFilter = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $mappedStatus = match ($statusFilter) {
            'menunggu' => 'menunggu',
            'disetujui', 'aktif' => 'aktif',
            'ditolak' => 'ditolak',
            default => null,
        };

        $query = User::where('role', 'penyelenggara')->latest();

        if ($mappedStatus !== null) {
            $query->where('status_akun', $mappedStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('institution_name', 'like', '%'.$search.'%');
            });
        }

        return compact('statusFilter', 'search', 'query');
    }

    /**
     * Detail akun penyelenggara beserta data institusi, kontak, dan berkas legalitas.
     */
    public function show(User $organizer): View
    {
        abort_unless($organizer->isPenyelenggara(), 404);

        $organizer->load('verifier');

        return view('admin.organizers.show', [
            'user' => Auth::user(),
            'organizer' => $organizer,
        ]);
    }

    /**
     * Lihat atau unduh berkas legalitas penyelenggara dari storage privat.
     */
    public function document(Request $request, User $organizer): BinaryFileResponse
    {
        abort_unless($organizer->isPenyelenggara(), 404);

        if (empty($organizer->legal_document_path) || ! Storage::disk('local')->exists($organizer->legal_document_path)) {
            abort(404, 'Berkas legalitas tidak ditemukan.');
        }

        $fullPath = Storage::disk('local')->path($organizer->legal_document_path);

        if ($request->boolean('download')) {
            return response()->download($fullPath, basename($fullPath));
        }

        return response()->file($fullPath);
    }

    /**
     * Setujui akun penyelenggara.
     */
    public function approve(User $organizer): RedirectResponse
    {
        abort_unless($organizer->isPenyelenggara(), 404);

        DB::transaction(function () use ($organizer): void {
            $organizer->update([
                'status_akun' => 'aktif',
                'rejection_reason' => null,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            $organizer->notify(new AdminDecisionNotification(
                category: 'organizer',
                status: 'disetujui',
                title: 'Akun Penyelenggara Disetujui',
                message: 'Akun penyelenggara Anda telah disetujui oleh admin. Anda sekarang dapat masuk dan mengajukan lomba.',
            ));
        });

        return redirect()
            ->route('admin.organizers.show', $organizer)
            ->with('success', "Akun penyelenggara {$organizer->name} berhasil disetujui.");
    }

    /**
     * Tolak akun penyelenggara dengan alasan wajib.
     */
    public function reject(Request $request, User $organizer): RedirectResponse
    {
        abort_unless($organizer->isPenyelenggara(), 404);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use ($organizer, $validated): void {
            $reason = trim($validated['rejection_reason']);

            $organizer->update([
                'status_akun' => 'ditolak',
                'rejection_reason' => $reason,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            $organizer->notify(new AdminDecisionNotification(
                category: 'organizer',
                status: 'ditolak',
                title: 'Akun Penyelenggara Ditolak',
                message: 'Pendaftaran akun penyelenggara Anda ditolak. Silakan perbaiki data dan daftar ulang.',
                reason: $reason,
            ));
        });

        return redirect()
            ->route('admin.organizers.show', $organizer)
            ->with('success', "Akun penyelenggara {$organizer->name} telah ditolak.");
    }
}
