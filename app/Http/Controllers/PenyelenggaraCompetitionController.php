<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Competition;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenyelenggaraCompetitionController extends Controller
{
    /**
     * Halaman khusus kelola & ajukan lomba milik penyelenggara.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $competitions = $user->competitions()
            ->with('reviewer')
            ->withCount([
                'registrations',
                'registrations as pending_verifications_count' => fn ($q) => $q->where('status', 'menunggu_verifikasi'),
                'registrations as verified_registrations_count' => fn ($q) => $q->where('status', 'terverifikasi'),
            ])
            ->latest()
            ->get();

        $announcements = Announcement::with('competition')
            ->whereHas('competition', fn ($q) => $q->where('user_id', $user->id))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->latest()
            ->get();

        return view('penyelenggara.competitions.index', compact('user', 'competitions', 'announcements'));
    }

    /**
     * Ajukan lomba baru (status persetujuan awal: menunggu).
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'short_title' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:50'],
            'category_label' => ['nullable', 'string', 'max:100'],
            'participation_type' => ['required', 'in:individu,tim'],
            'education_levels' => ['required', 'array', 'min:1'],
            'education_levels.*' => ['string', 'in:SD,SMP,SMA,SMK,Lainnya'],
            'registration_fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
            'proposal' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'description' => ['nullable', 'string'],
            'branches_text' => ['nullable', 'string'],
            'requirements_text' => ['nullable', 'string'],
            'syllabus_text' => ['nullable', 'string'],
            'prizes_text' => ['nullable', 'string'],
            'total_prize_summary' => ['nullable', 'string', 'max:150'],
            'registration_start' => ['nullable', 'date'],
            'registration_end' => ['nullable', 'date'],
            'technical_meeting_date' => ['nullable', 'date'],
            'event_date' => ['nullable', 'date'],
            'final_date' => ['nullable', 'date'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'venue_address' => ['nullable', 'string', 'max:500'],
            'group_link' => ['nullable', 'url', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:150'],
            'exam_link' => ['nullable', 'url', 'max:255'],
            'guidebook_url' => ['nullable', 'url', 'max:255'],
        ], [
            'proposal.required' => 'Dokumen proposal lomba wajib diunggah.',
            'proposal.mimes' => 'Proposal harus berformat PDF, DOC, DOCX, JPG, atau PNG.',
            'proposal.max' => 'Ukuran file proposal maksimal 5 MB.',
        ]);

        $title = trim($validated['title']);
        $shortTitle = ! empty($validated['short_title'])
            ? trim($validated['short_title'])
            : Str::limit($title, 60, '');
        $category = ! empty($validated['category']) ? trim($validated['category']) : 'umum';
        $categoryLabel = ! empty($validated['category_label']) ? trim($validated['category_label']) : 'Kompetisi Olimpiade';

        $branches = $this->splitLines($validated['branches_text'] ?? '');
        $requirements = $this->splitLines($validated['requirements_text'] ?? '');
        $syllabus = $this->splitLines($validated['syllabus_text'] ?? '');
        $prizes = $this->splitLines($validated['prizes_text'] ?? '');

        $proposalFile = $request->file('proposal');
        $proposalPath = $proposalFile->store('proposals', 'local');
        $description = ! empty($validated['description'])
            ? trim($validated['description'])
            : 'Dokumen proposal terlampir: '.$proposalFile->getClientOriginalName();

        $slugBase = Str::slug($shortTitle) ?: 'lomba';
        $slug = $slugBase.'-'.Str::lower(Str::random(5));

        Competition::create([
            'user_id' => $user->id,
            'slug' => $slug,
            'title' => $title,
            'short_title' => $shortTitle,
            'organizer' => $user->institution_name ?: $user->name,
            'category' => $category,
            'category_label' => $categoryLabel,
            'participation_type' => $validated['participation_type'],
            'min_team_members' => 1,
            'max_team_members' => $validated['participation_type'] === 'tim' ? 3 : 1,
            'education_levels' => $validated['education_levels'],
            'education_label' => implode(', ', $validated['education_levels']),
            'status' => 'segera',
            'approval_status' => 'menunggu',
            'is_published' => false,
            'registration_fee' => (int) $validated['registration_fee'],
            'fee_unit' => $validated['participation_type'] === 'tim' ? 'Tim' : 'Peserta',
            'quota' => (int) $validated['quota'],
            'registration_start' => $validated['registration_start'] ?? null,
            'registration_end' => $validated['registration_end'] ?? null,
            'technical_meeting_date' => $validated['technical_meeting_date'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'final_date' => $validated['final_date'] ?? null,
            'total_prize_summary' => ! empty($validated['total_prize_summary']) ? trim($validated['total_prize_summary']) : null,
            'description' => $description,
            'branches' => $branches,
            'requirements' => $requirements,
            'syllabus' => $syllabus,
            'prizes' => $prizes,
            'timeline' => $this->buildTimeline($validated),
            'venue_name' => ! empty($validated['venue_name']) ? trim($validated['venue_name']) : null,
            'venue_address' => ! empty($validated['venue_address']) ? trim($validated['venue_address']) : null,
            'group_link' => $validated['group_link'] ?? null,
            'contact_person' => ! empty($validated['contact_person']) ? trim($validated['contact_person']) : null,
            'exam_link' => $validated['exam_link'] ?? null,
            'guidebook_url' => $validated['guidebook_url'] ?? null,
            'juknis_path' => $proposalPath,
        ]);

        return redirect()
            ->route('penyelenggara.competitions.index')
            ->with('success', 'Pengajuan lomba berhasil dikirim dan sedang menunggu persetujuan admin.');
    }

    /**
     * Perbaiki dan ajukan ulang lomba yang ditolak.
     */
    public function update(Request $request, Competition $competition): RedirectResponse
    {
        abort_unless((int) $competition->user_id === (int) Auth::id(), 403);

        if ($competition->approval_status !== 'ditolak') {
            return back()->with('error', 'Hanya pengajuan lomba berstatus ditolak yang dapat diajukan ulang.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quota' => ['required', 'integer', 'min:1'],
            'registration_fee' => ['required', 'integer', 'min:0'],
            'branches_text' => ['nullable', 'string'],
            'requirements_text' => ['nullable', 'string'],
            'guidebook_url' => ['nullable', 'url', 'max:255'],
            'proposal' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'juknis' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $juknisPath = $competition->juknis_path;
        $description = ! empty($validated['description'])
            ? trim($validated['description'])
            : $competition->description;

        $uploadedFile = $request->file('proposal') ?? $request->file('juknis');
        if ($uploadedFile !== null) {
            if ($juknisPath) {
                Storage::disk('local')->delete($juknisPath);
            }
            $juknisPath = $uploadedFile->store('proposals', 'local');
            if (empty($validated['description'])) {
                $description = 'Dokumen proposal terlampir: '.$uploadedFile->getClientOriginalName();
            }
        }

        $title = trim($validated['title']);

        $competition->update([
            'title' => $title,
            'short_title' => Str::limit($title, 60, ''),
            'description' => $description,
            'quota' => (int) $validated['quota'],
            'registration_fee' => (int) $validated['registration_fee'],
            'branches' => $this->splitLines($validated['branches_text'] ?? ''),
            'requirements' => $this->splitLines($validated['requirements_text'] ?? ''),
            'guidebook_url' => $validated['guidebook_url'] ?? $competition->guidebook_url,
            'juknis_path' => $juknisPath,
            'approval_status' => 'menunggu',
            'is_published' => false,
            'revision_notes' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        return redirect()
            ->route('penyelenggara.competitions.index')
            ->with('success', "Pengajuan lomba \"{$competition->title}\" berhasil diperbarui dan diajukan ulang.");
    }

    /**
     * Publikasikan lomba yang sudah disetujui admin.
     */
    public function publish(Competition $competition): RedirectResponse
    {
        abort_unless((int) $competition->user_id === (int) Auth::id(), 403);

        if ($competition->approval_status !== 'disetujui') {
            return back()->with('error', 'Lomba belum disetujui admin sehingga belum dapat dipublikasikan.');
        }

        $competition->update([
            'is_published' => true,
            'status' => 'buka',
        ]);

        return redirect()
            ->route('penyelenggara.dashboard')
            ->with('success', "Lomba \"{$competition->title}\" berhasil dipublikasikan!");
    }

    /**
     * Perbarui jadwal, status pendaftaran, lokasi ujian, dan tautan lomba yang disetujui.
     */
    public function updateSchedule(Request $request, Competition $competition): RedirectResponse
    {
        abort_unless((int) $competition->user_id === (int) Auth::id(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:buka,segera,tutup'],
            'registration_start' => ['nullable', 'date'],
            'registration_end' => ['nullable', 'date'],
            'technical_meeting_date' => ['nullable', 'date'],
            'event_date' => ['nullable', 'date'],
            'final_date' => ['nullable', 'date'],
            'total_prize_summary' => ['nullable', 'string', 'max:150'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'venue_address' => ['nullable', 'string', 'max:500'],
            'group_link' => ['nullable', 'url', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:150'],
            'exam_link' => ['nullable', 'url', 'max:255'],
            'syllabus_text' => ['nullable', 'string'],
            'prizes_text' => ['nullable', 'string'],
        ]);

        $timeline = $this->buildTimeline($validated);

        $competition->update([
            'status' => $validated['status'],
            'registration_start' => $validated['registration_start'] ?? null,
            'registration_end' => $validated['registration_end'] ?? null,
            'technical_meeting_date' => $validated['technical_meeting_date'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'final_date' => $validated['final_date'] ?? null,
            'total_prize_summary' => ! empty($validated['total_prize_summary']) ? trim($validated['total_prize_summary']) : $competition->total_prize_summary,
            'venue_name' => ! empty($validated['venue_name']) ? trim($validated['venue_name']) : $competition->venue_name,
            'venue_address' => ! empty($validated['venue_address']) ? trim($validated['venue_address']) : $competition->venue_address,
            'group_link' => $validated['group_link'] ?? null,
            'contact_person' => ! empty($validated['contact_person']) ? trim($validated['contact_person']) : null,
            'exam_link' => $validated['exam_link'] ?? null,
            'syllabus' => array_key_exists('syllabus_text', $validated) && trim((string) $validated['syllabus_text']) !== ''
                ? $this->splitLines((string) $validated['syllabus_text'])
                : $competition->syllabus,
            'prizes' => array_key_exists('prizes_text', $validated) && trim((string) $validated['prizes_text']) !== ''
                ? $this->splitLines((string) $validated['prizes_text'])
                : $competition->prizes,
            'timeline' => $timeline !== [] ? $timeline : $competition->timeline,
        ]);

        return back()->with('success', "Jadwal dan pengaturan lomba \"{$competition->short_title}\" berhasil diperbarui.");
    }

    /**
     * Publikasikan pengumuman baru untuk lomba milik penyelenggara.
     */
    public function storeAnnouncement(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'competition_id' => [
                'required',
                Rule::exists('competitions', 'id')->where('user_id', $user->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:info,penting,jadwal,hasil'],
            'body' => ['required', 'string', 'min:10', 'max:3000'],
            'is_pinned' => ['nullable', 'boolean'],
        ], [
            'competition_id.required' => 'Pilih lomba terkait pengumuman.',
            'competition_id.exists' => 'Lomba tidak valid atau bukan milik akun penyelenggara Anda.',
            'title.required' => 'Judul pengumuman wajib diisi.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'body.min' => 'Isi pengumuman minimal 10 karakter.',
        ]);

        Announcement::create([
            'competition_id' => (int) $validated['competition_id'],
            'title' => trim($validated['title']),
            'category' => $validated['category'],
            'body' => trim($validated['body']),
            'is_pinned' => $request->boolean('is_pinned'),
            'published_at' => now(),
        ]);

        return back()->with('success', 'Pengumuman lomba berhasil dipublikasikan ke dashboard peserta.');
    }

    /**
     * Sematkan atau lepas sematan pengumuman lomba milik penyelenggara.
     */
    public function toggleAnnouncementPin(Announcement $announcement): RedirectResponse
    {
        $announcement->loadMissing('competition');
        abort_unless((int) $announcement->competition?->user_id === (int) Auth::id(), 403);

        $announcement->update([
            'is_pinned' => ! $announcement->is_pinned,
        ]);

        return back()->with('success', $announcement->is_pinned ? 'Pengumuman disematkan di urutan teratas.' : 'Sematan pengumuman dilepas.');
    }

    /**
     * Tandai seluruh notifikasi penyelenggara sebagai sudah dibaca.
     */
    public function markNotificationsRead(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }

    /**
     * Bangun daftar timeline otomatis dari tanggal-tanggal tahapan yang diisi.
     *
     * @param  array<string, mixed>  $data
     * @return array<int, array<string, mixed>>
     */
    private function buildTimeline(array $data): array
    {
        $timeline = [];
        $step = 1;

        if (! empty($data['registration_start']) || ! empty($data['registration_end'])) {
            $start = ! empty($data['registration_start']) ? Carbon::parse($data['registration_start'])->translatedFormat('d M Y') : 'Dibuka';
            $end = ! empty($data['registration_end']) ? Carbon::parse($data['registration_end'])->translatedFormat('d M Y') : 'Selesai';
            $timeline[] = [
                'step' => $step++,
                'title' => 'Pendaftaran & Verifikasi',
                'date_label' => "{$start} – {$end}",
                'description' => 'Registrasi akun, pemilihan cabang lomba, unggah berkas, dan verifikasi pembayaran.',
            ];
        }

        if (! empty($data['technical_meeting_date'])) {
            $timeline[] = [
                'step' => $step++,
                'title' => 'Technical Meeting',
                'date_label' => Carbon::parse($data['technical_meeting_date'])->translatedFormat('d M Y'),
                'description' => 'Penjelasan tata tertib pelaksanaan ujian dan koordinasi teknis peserta.',
            ];
        }

        if (! empty($data['event_date'])) {
            $timeline[] = [
                'step' => $step++,
                'title' => 'Babak Penyisihan',
                'date_label' => Carbon::parse($data['event_date'])->translatedFormat('d M Y'),
                'description' => 'Pelaksanaan kompetisi babak penyisihan sesuai jadwal dan lokasi resmi.',
            ];
        }

        if (! empty($data['final_date'])) {
            $timeline[] = [
                'step' => $step++,
                'title' => 'Babak Final & Awarding',
                'date_label' => Carbon::parse($data['final_date'])->translatedFormat('d M Y'),
                'description' => 'Pelaksanaan babak final dan pengumuman juara resmi.',
            ];
        }

        return $timeline;
    }

    /**
     * @return array<int, string>
     */
    private function splitLines(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text) ?: [])
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
