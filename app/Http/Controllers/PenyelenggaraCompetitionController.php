<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

        return view('penyelenggara.competitions.index', compact('user', 'competitions'));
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
            'short_title' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'category_label' => ['required', 'string', 'max:100'],
            'participation_type' => ['required', 'in:individu,tim'],
            'education_levels' => ['required', 'array', 'min:1'],
            'education_levels.*' => ['string', 'in:SD,SMP,SMA,SMK,Lainnya'],
            'registration_fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'min:20'],
            'branches_text' => ['nullable', 'string'],
            'requirements_text' => ['nullable', 'string'],
            'guidebook_url' => ['nullable', 'url', 'max:255'],
            'juknis' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $branches = $this->splitLines($validated['branches_text'] ?? '');
        $requirements = $this->splitLines($validated['requirements_text'] ?? '');
        $juknisPath = $request->hasFile('juknis')
            ? $request->file('juknis')->store('juknis', 'local')
            : null;

        $slugBase = Str::slug($validated['short_title']);
        $slug = $slugBase.'-'.Str::lower(Str::random(5));

        Competition::create([
            'user_id' => $user->id,
            'slug' => $slug,
            'title' => trim($validated['title']),
            'short_title' => trim($validated['short_title']),
            'organizer' => $user->institution_name ?: $user->name,
            'category' => trim($validated['category']),
            'category_label' => trim($validated['category_label']),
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
            'description' => trim($validated['description']),
            'branches' => $branches,
            'requirements' => $requirements,
            'guidebook_url' => $validated['guidebook_url'] ?? null,
            'juknis_path' => $juknisPath,
        ]);

        return redirect()
            ->route('penyelenggara.dashboard')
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
            'description' => ['required', 'string', 'min:20'],
            'quota' => ['required', 'integer', 'min:1'],
            'registration_fee' => ['required', 'integer', 'min:0'],
            'branches_text' => ['nullable', 'string'],
            'requirements_text' => ['nullable', 'string'],
            'guidebook_url' => ['nullable', 'url', 'max:255'],
            'juknis' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $juknisPath = $competition->juknis_path;
        if ($request->hasFile('juknis')) {
            if ($juknisPath) {
                Storage::disk('local')->delete($juknisPath);
            }
            $juknisPath = $request->file('juknis')->store('juknis', 'local');
        }

        $competition->update([
            'title' => trim($validated['title']),
            'description' => trim($validated['description']),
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
            ->route('penyelenggara.dashboard')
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
