<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Halaman utama Dashboard Admin (monitoring dengan query agregat).
     */
    public function index(): View
    {
        $user = Auth::user();

        $totalCompetitions = Competition::count();
        $activeOrganizers = User::where('role', 'penyelenggara')
            ->where('status_akun', 'aktif')
            ->count();
        $totalParticipants = User::where('role', 'peserta')->count();
        $participatingParticipants = CompetitionRegistration::distinct('user_id')->count('user_id');
        $pendingOrganizersCount = User::where('role', 'penyelenggara')
            ->where('status_akun', 'menunggu')
            ->count();
        $pendingCompetitionsCount = Competition::where('approval_status', 'menunggu')->count();

        $recentPendingOrganizers = User::where('role', 'penyelenggara')
            ->where('status_akun', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        $recentPendingCompetitions = Competition::with('submitter')
            ->where('approval_status', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'user',
            'totalCompetitions',
            'activeOrganizers',
            'totalParticipants',
            'participatingParticipants',
            'pendingOrganizersCount',
            'pendingCompetitionsCount',
            'recentPendingOrganizers',
            'recentPendingCompetitions'
        ));
    }
}
