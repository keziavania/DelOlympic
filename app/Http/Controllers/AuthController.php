<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\RememberedAccountManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(
        private readonly RememberedAccountManager $rememberedAccounts
    ) {}

    /**
     * Tampilkan halaman login.
     */
    public function showLogin(Request $request)
    {
        // Jika sudah login, langsung redirect ke dashboard sesuai role
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login', [
            'rememberedAccounts' => $this->rememberedAccounts->getAccounts($request),
        ]);
    }

    /**
     * Proses login pengguna (mendukung login biasa dan akun tersimpan di perangkat ini).
     */
    public function login(Request $request): RedirectResponse
    {
        $useQuickLogin = $request->boolean('use_quick_login');
        $remember      = $request->boolean('remember');

        if ($useQuickLogin) {
            $request->validate([
                'email' => ['required', 'email', 'max:255'],
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email'    => 'Format email tidak valid.',
                'email.max'      => 'Email terlalu panjang.',
            ]);
        } else {
            $request->validate([
                'email'    => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:6'],
            ], [
                'email.required'    => 'Email wajib diisi.',
                'email.email'       => 'Format email tidak valid.',
                'email.max'         => 'Email terlalu panjang.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min'      => 'Kata sandi minimal 6 karakter.',
            ]);
        }

        // Rate limiting: maksimal 5 percobaan per menit per email+IP
        $throttleKey = Str::lower((string) $request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
                ]);
        }

        // Jalur 1: Masuk cepat menggunakan akun tersimpan (token HttpOnly terenkripsi)
        if ($useQuickLogin) {
            $quickUser = $this->rememberedAccounts->resolveQuickLoginUser($request, (string) $request->email);

            if ($quickUser === null) {
                RateLimiter::hit($throttleKey, 60);

                return back()
                    ->withInput($request->only('email', 'remember'))
                    ->withErrors([
                        'password' => 'Sesi tersimpan untuk akun ini sudah berakhir. Silakan masukkan kata sandi Anda kembali.',
                    ]);
            }

            if ($blockedResponse = $this->checkAccountStatus($request, $quickUser)) {
                return $blockedResponse;
            }

            Auth::login($quickUser, $remember);
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $this->rememberedAccounts->remember(
                $request,
                $quickUser,
                ! empty($quickUser->google_id) ? 'google' : 'email',
                $remember
            );

            return $this->redirectByRole($quickUser);
        }

        // Jalur 2: Autentikasi email + kata sandi standar
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $remember)) {
            /** @var User $user */
            $user = Auth::user();

            if ($blockedResponse = $this->checkAccountStatus($request, $user)) {
                return $blockedResponse;
            }

            // Reset rate limiter setelah berhasil login
            RateLimiter::clear($throttleKey);

            // Regenerasi sesi untuk keamanan
            $request->session()->regenerate();

            // Simpan akun ke daftar perangkat ini (aktif masuk cepat bila "Ingat saya" dicentang)
            $this->rememberedAccounts->remember($request, $user, 'email', $remember);

            // Redirect berdasarkan role
            return $this->redirectByRole($user);
        }

        // Login gagal — tambah hitungan rate limiter
        RateLimiter::hit($throttleKey, 60);

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
    }

    /**
     * Hapus satu akun dari daftar akun tersimpan di perangkat ini.
     */
    public function forgetRememberedAccount(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $this->rememberedAccounts->forget($request, $validated['email']);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'ok']);
        }

        return redirect()->route('login');
    }

    /**
     * Cek apakah status akun diblokir / masih menunggu verifikasi admin.
     */
    private function checkAccountStatus(Request $request, User $user): ?RedirectResponse
    {
        if ($user->status_akun === 'menunggu') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Akun Anda sedang menunggu persetujuan admin. Harap tunggu konfirmasi melalui email.',
                ]);
        }

        if ($user->status_akun === 'ditolak') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $reason = $user->rejection_reason
                ? ' Alasan: ' . $user->rejection_reason . '.'
                : '';

            $reapplyHint = $user->role === 'penyelenggara'
                ? ' Anda dapat memperbaiki data dan mendaftar ulang melalui halaman pendaftaran Penyelenggara.'
                : ' Silakan hubungi administrator untuk informasi lebih lanjut.';

            $redirect = back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Akun Anda telah ditolak.' . $reason . $reapplyHint,
                ]);

            if ($user->role === 'penyelenggara') {
                $redirect->with('rejected_reapply_url', route('register', ['role' => 'penyelenggara']));
            }

            return $redirect;
        }

        return null;
    }

    /**
     * Proses logout pengguna.
     */
    public function logout(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user !== null) {
            $alreadyStored = collect($this->rememberedAccounts->getAccounts($request))
                ->contains(fn (array $acc): bool => $acc['email'] === strtolower((string) $user->email));

            if (! $alreadyStored) {
                $this->rememberedAccounts->remember(
                    $request,
                    $user,
                    ! empty($user->google_id) ? 'google' : 'email',
                    true
                );
            }
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Redirect pengguna ke dashboard sesuai role-nya.
     */
    private function redirectByRole($user)
    {
        if ($user->role === 'peserta' && ! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return match ($user->role) {
            'admin'         => redirect()->route('admin.dashboard'),
            'penyelenggara' => redirect()->route('penyelenggara.dashboard'),
            'peserta'       => redirect()->route('peserta.dashboard'),
            default         => redirect()->route('login')->withErrors(['email' => 'Role akun tidak dikenali.']),
        };
    }
}
