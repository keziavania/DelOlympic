<?php

namespace App\Http\Controllers;

use App\Models\CompetitionRegistration;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function adminDashboard()
    {
        $user = Auth::user();
        return view('dashboard.admin', compact('user'));
    }

    /**
     * Dashboard Penyelenggara
     */
    public function penyelenggaraDashboard()
    {
        /** @var \App\Models\User $user */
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

        $notifications = $user->notifications()->latest()->take(10)->get();

        $registrationQuery = CompetitionRegistration::query()
            ->whereHas('competition', fn ($q) => $q->where('user_id', $user->id));

        $registrationStats = [
            'total_competitions' => $competitions->count(),
            'published_competitions' => $competitions->where('is_published', true)->count(),
            'total_registrations' => (clone $registrationQuery)->count(),
            'pending_verification' => (clone $registrationQuery)->where('status', 'menunggu_verifikasi')->count(),
            'needs_revision' => (clone $registrationQuery)->where('status', 'revisi')->count(),
            'verified' => (clone $registrationQuery)->where('status', 'terverifikasi')->count(),
            'rejected' => (clone $registrationQuery)->where('status', 'ditolak')->count(),
        ];

        $pendingRegistrations = (clone $registrationQuery)
            ->with(['user', 'competition'])
            ->whereIn('status', ['menunggu_verifikasi', 'revisi', 'menunggu_pembayaran'])
            ->orderByRaw("CASE WHEN status = 'menunggu_verifikasi' THEN 0 WHEN status = 'revisi' THEN 1 ELSE 2 END")
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard.penyelenggara', compact(
            'user',
            'competitions',
            'notifications',
            'registrationStats',
            'pendingRegistrations'
        ));
    }

    /**
     * Dashboard Peserta
     */
    public function pesertaDashboard()
    {
        $user = Auth::user();
        return view('dashboard.peserta', compact('user'));
    }
}
