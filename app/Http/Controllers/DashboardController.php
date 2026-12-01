<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        $competitions = $user->competitions()->with('reviewer')->latest()->get();
        $notifications = $user->notifications()->latest()->take(10)->get();

        return view('dashboard.penyelenggara', compact('user', 'competitions', 'notifications'));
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
