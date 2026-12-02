<?php

use App\Http\Controllers\Admin\AdminCompetitionController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrganizerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PenyelenggaraCompetitionController;
use App\Http\Controllers\PenyelenggaraRegistrationController;
use App\Http\Controllers\PesertaDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Del Olympic
|--------------------------------------------------------------------------
|
| Semua route aplikasi web didefinisikan di sini.
| Route dikelompokkan berdasarkan akses (publik / auth / role).
|
*/

// ============================================================
// ROUTE PUBLIK — Halaman Landing (Welcome) & Cek Sertifikat
// ============================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cek-sertifikat', [CertificateVerificationController::class, 'index'])->name('certificates.verify');


// ============================================================
// ROUTE AUTH — Login, Pendaftaran 2 Langkah & Google OAuth
// ============================================================
Route::middleware('guest')->group(function () {
    // Halaman form login (GET)
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');

    // Proses login (POST) & hapus akun tersimpan di perangkat
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');
    Route::post('/masuk/akun-tersimpan/hapus', [AuthController::class, 'forgetRememberedAccount'])->name('login.remembered.forget');

    // Lupa Kata Sandi & Reset Kata Sandi
    Route::get('/lupa-kata-sandi', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/lupa-kata-sandi', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-kata-sandi/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-kata-sandi', [PasswordResetController::class, 'reset'])->name('password.update');

    // Pendaftaran Langkah 1: Pilihan Peran & Buat Akun
    Route::get('/daftar', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'storeStepOne'])->name('register.post');
    Route::post('/daftar/langkah-1', [RegisterController::class, 'storeStepOne'])->name('register.step1');

    // Pendaftaran Langkah 2: Lengkapi Biodata
    Route::get('/daftar/lengkapi-biodata', [RegisterController::class, 'showBiodata'])->name('register.biodata');
    Route::post('/daftar/lengkapi-biodata', [RegisterController::class, 'completeRegistration'])->name('register.complete');

    // Autentikasi Google OAuth (Daftar & Masuk)
    Route::get('/daftar/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/daftar/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

// ============================================================
// ROUTE VERIFIKASI EMAIL (Harus sudah login)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/email/verifikasi', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');

    Route::get('/email/verifikasi/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');

    Route::post('/email/verifikasi/kirim-ulang', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Logout
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});


// ============================================================
// ROUTE DASHBOARD — Dilindungi oleh Auth + Role Middleware
// ============================================================

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Verifikasi Akun Penyelenggara
    Route::get('/penyelenggara', [AdminOrganizerController::class, 'index'])->name('organizers.index');
    Route::get('/penyelenggara/export', [AdminOrganizerController::class, 'export'])->name('organizers.export');
    Route::get('/penyelenggara/{organizer}', [AdminOrganizerController::class, 'show'])->name('organizers.show');
    Route::get('/penyelenggara/{organizer}/berkas', [AdminOrganizerController::class, 'document'])->name('organizers.document');
    Route::post('/penyelenggara/{organizer}/setujui', [AdminOrganizerController::class, 'approve'])->name('organizers.approve');
    Route::post('/penyelenggara/{organizer}/tolak', [AdminOrganizerController::class, 'reject'])->name('organizers.reject');

    // Verifikasi Pengajuan Lomba
    Route::get('/pengajuan-lomba', [AdminCompetitionController::class, 'index'])->name('competitions.index');
    Route::get('/pengajuan-lomba/{competition}', [AdminCompetitionController::class, 'show'])->name('competitions.show');
    Route::get('/pengajuan-lomba/{competition}/juknis', [AdminCompetitionController::class, 'juknis'])->name('competitions.juknis');
    Route::post('/pengajuan-lomba/{competition}/setujui', [AdminCompetitionController::class, 'approve'])->name('competitions.approve');
    Route::post('/pengajuan-lomba/{competition}/tolak', [AdminCompetitionController::class, 'reject'])->name('competitions.reject');

    // Profil & Keamanan Admin
    Route::get('/profil', [ProfileController::class, 'showAdminProfile'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'updateAdminProfile'])->name('profile.update');
});

// Dashboard Penyelenggara
Route::middleware(['auth', 'role:penyelenggara'])->prefix('penyelenggara')->name('penyelenggara.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'penyelenggaraDashboard'])->name('dashboard');
    Route::get('/lomba', [PenyelenggaraCompetitionController::class, 'index'])->name('competitions.index');
    Route::post('/lomba', [PenyelenggaraCompetitionController::class, 'store'])->name('competitions.store');
    Route::put('/lomba/{competition}', [PenyelenggaraCompetitionController::class, 'update'])->name('competitions.update');
    Route::put('/lomba/{competition}/jadwal', [PenyelenggaraCompetitionController::class, 'updateSchedule'])->name('competitions.schedule.update');
    Route::post('/lomba/{competition}/publikasikan', [PenyelenggaraCompetitionController::class, 'publish'])->name('competitions.publish');
    Route::post('/pengumuman', [PenyelenggaraCompetitionController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::post('/pengumuman/{announcement}/pin', [PenyelenggaraCompetitionController::class, 'toggleAnnouncementPin'])->name('announcements.pin');
    Route::post('/notifikasi/baca-semua', [PenyelenggaraCompetitionController::class, 'markNotificationsRead'])->name('notifications.read');

    // Verifikasi Berkas & Status Pendaftaran Peserta
    Route::get('/peserta', [PenyelenggaraRegistrationController::class, 'index'])->name('participants.index');
    Route::get('/peserta/export', [PenyelenggaraRegistrationController::class, 'export'])->name('participants.export');
    Route::get('/peserta/{registration}', [PenyelenggaraRegistrationController::class, 'show'])->name('participants.show');
    Route::get('/peserta/{registration}/berkas/{type}', [PenyelenggaraRegistrationController::class, 'document'])->name('participants.document');
    Route::post('/peserta/{registration}/terima', [PenyelenggaraRegistrationController::class, 'approve'])->name('participants.approve');
    Route::post('/peserta/{registration}/revisi', [PenyelenggaraRegistrationController::class, 'revise'])->name('participants.revise');
    Route::post('/peserta/{registration}/tolak', [PenyelenggaraRegistrationController::class, 'reject'])->name('participants.reject');
    Route::post('/peserta/{registration}/hasil', [PenyelenggaraRegistrationController::class, 'updateResult'])->name('participants.result');

    // Profil & Keamanan Penyelenggara
    Route::get('/profil', [ProfileController::class, 'showOrganizerProfile'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'updateOrganizerProfile'])->name('profile.update');
});

// Dashboard Peserta (Wajib Email Terverifikasi)
Route::middleware(['auth', 'verified', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/dashboard', [PesertaDashboardController::class, 'index'])->name('dashboard');

    // Jelajah & Detail Lomba Menyeluruh
    Route::get('/lomba', [PesertaDashboardController::class, 'explore'])->name('competitions.index');
    Route::get('/lomba/{competition}', [PesertaDashboardController::class, 'showCompetition'])->name('competitions.show');
    Route::post('/lomba/{competition}/daftar', [PesertaDashboardController::class, 'registerCompetition'])->name('competitions.register');

    // Lomba Saya, Unggah Berkas, & Kartu Peserta
    Route::get('/lomba-saya', [PesertaDashboardController::class, 'myCompetitions'])->name('registrations.index');
    Route::post('/lomba-saya/{registration}/berkas', [PesertaDashboardController::class, 'uploadDocuments'])->name('registrations.upload');
    Route::get('/lomba-saya/{registration}/berkas/{type}', [PesertaDashboardController::class, 'document'])->name('registrations.document');
    Route::get('/lomba-saya/{registration}/kartu', [PesertaDashboardController::class, 'participantCard'])->name('registrations.card');

    // Notifikasi, Jadwal, Pengumuman, Sertifikat, & Profil
    Route::post('/notifikasi/baca-semua', [PesertaDashboardController::class, 'markNotificationsRead'])->name('notifications.read');
    Route::get('/jadwal', [PesertaDashboardController::class, 'schedule'])->name('schedule');
    Route::get('/sertifikat', [PesertaDashboardController::class, 'certificates'])->name('certificates');
    Route::get('/profil', [PesertaDashboardController::class, 'profile'])->name('profile');
    Route::put('/profil', [PesertaDashboardController::class, 'updateProfile'])->name('profile.update');
});
