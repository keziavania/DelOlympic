<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Notifications\AdminDecisionNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminCompetitionController extends Controller
{
    /**
     * Daftar pengajuan lomba dengan filter status.
     */
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $allowedStatuses = ['menunggu', 'disetujui', 'ditolak'];
        $query = Competition::with(['submitter', 'reviewer'])->latest();

        if (in_array($statusFilter, $allowedStatuses, true)) {
            $query->where('approval_status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('short_title', 'like', '%'.$search.'%')
                    ->orWhere('organizer', 'like', '%'.$search.'%')
                    ->orWhere('category_label', 'like', '%'.$search.'%');
            });
        }

        $competitions = $query->paginate(12)->withQueryString();

        $counts = [
            'semua' => Competition::count(),
            'menunggu' => Competition::where('approval_status', 'menunggu')->count(),
            'disetujui' => Competition::where('approval_status', 'disetujui')->count(),
            'ditolak' => Competition::where('approval_status', 'ditolak')->count(),
        ];

        return view('admin.competitions.index', [
            'user' => Auth::user(),
            'competitions' => $competitions,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    /**
     * Halaman detail pengajuan lomba (proposal/deskripsi, cabang, kuota, biaya, persyaratan, juknis).
     */
    public function show(Competition $competition): View
    {
        $competition->load(['submitter', 'reviewer']);

        return view('admin.competitions.show', [
            'user' => Auth::user(),
            'competition' => $competition,
        ]);
    }

    /**
     * Lihat atau unduh dokumen juknis dari storage privat.
     */
    public function juknis(Request $request, Competition $competition): BinaryFileResponse
    {
        if (empty($competition->juknis_path) || ! Storage::disk('local')->exists($competition->juknis_path)) {
            abort(404, 'Dokumen juknis tidak ditemukan.');
        }

        $fullPath = Storage::disk('local')->path($competition->juknis_path);

        if ($request->boolean('download')) {
            return response()->download($fullPath, basename($fullPath));
        }

        return response()->file($fullPath);
    }

    /**
     * Setujui pengajuan lomba (menggunakan DB::transaction).
     */
    public function approve(Competition $competition): RedirectResponse
    {
        DB::transaction(function () use ($competition): void {
            $competition->update([
                'approval_status' => 'disetujui',
                'revision_notes' => null,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            if ($competition->submitter !== null) {
                $competition->submitter->notify(new AdminDecisionNotification(
                    category: 'competition',
                    status: 'disetujui',
                    title: 'Pengajuan Lomba Disetujui',
                    message: "Pengajuan lomba \"{$competition->title}\" telah disetujui admin dan siap Anda publikasikan.",
                    targetSlug: $competition->slug,
                ));
            }
        });

        return redirect()
            ->route('admin.competitions.show', $competition)
            ->with('success', "Pengajuan lomba \"{$competition->title}\" berhasil disetujui.");
    }

    /**
     * Tolak pengajuan lomba dengan catatan revisi wajib (menggunakan DB::transaction).
     */
    public function reject(Request $request, Competition $competition): RedirectResponse
    {
        $validated = $request->validate([
            'revision_notes' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'revision_notes.required' => 'Catatan revisi wajib diisi saat menolak pengajuan lomba.',
            'revision_notes.min' => 'Catatan revisi minimal 5 karakter.',
            'revision_notes.max' => 'Catatan revisi maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($competition, $validated): void {
            $notes = trim($validated['revision_notes']);

            $competition->update([
                'approval_status' => 'ditolak',
                'is_published' => false,
                'revision_notes' => $notes,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            if ($competition->submitter !== null) {
                $competition->submitter->notify(new AdminDecisionNotification(
                    category: 'competition',
                    status: 'ditolak',
                    title: 'Pengajuan Lomba Ditolak / Perlu Revisi',
                    message: "Pengajuan lomba \"{$competition->title}\" ditolak oleh admin. Silakan perbaiki dan ajukan ulang.",
                    reason: $notes,
                    targetSlug: $competition->slug,
                ));
            }
        });

        return redirect()
            ->route('admin.competitions.show', $competition)
            ->with('success', "Pengajuan lomba \"{$competition->title}\" telah ditolak dengan catatan revisi.");
    }
}
