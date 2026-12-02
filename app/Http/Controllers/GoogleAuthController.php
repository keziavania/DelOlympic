<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\RememberedAccountManager;
use GuzzleHttp\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function __construct(
        private readonly RememberedAccountManager $rememberedAccounts
    ) {}

    /**
     * Arahkan pengguna ke halaman autentikasi Google OAuth.
     */
    public function redirect(Request $request): RedirectResponse
    {
        $role = $request->query('role', 'peserta');
        if (! in_array($role, ['peserta', 'penyelenggara'], true)) {
            $role = 'peserta';
        }

        $intent = $request->query('intent', 'register');
        if (! in_array($intent, ['register', 'login'], true)) {
            $intent = 'register';
        }

        if (! $this->isGoogleConfigured()) {
            $targetRoute = $intent === 'login' ? 'login' : 'register';
            $params = $intent === 'register' ? ['role' => $role] : [];

            return redirect()
                ->route($targetRoute, $params)
                ->with('error', 'Login dengan Google belum aktif karena GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env belum diisi.');
        }

        $request->session()->put('google_auth_role', $role);
        $request->session()->put('google_auth_intent', $intent);

        $oauthParams = ['prompt' => 'select_account'];
        $loginHint = trim((string) $request->query('login_hint', ''));
        if ($loginHint !== '' && filter_var($loginHint, FILTER_VALIDATE_EMAIL)) {
            $oauthParams['login_hint'] = $loginHint;
        }

        return Socialite::driver('google')
            ->with($oauthParams)
            ->redirect();
    }

    /**
     * Tangani callback setelah pengguna memilih akun Google.
     */
    public function callback(Request $request): RedirectResponse
    {
        $role = $request->session()->pull('google_auth_role', 'peserta');
        $intent = $request->session()->pull('google_auth_intent', 'register');

        if (! in_array($role, ['peserta', 'penyelenggara'], true)) {
            $role = 'peserta';
        }

        if (! $this->isGoogleConfigured()) {
            return redirect()
                ->route('register', ['role' => $role])
                ->with('error', 'Konfigurasi Google OAuth belum lengkap di file .env.');
        }

        try {
            $driver = Socialite::driver('google');

            if (($caBundle = $this->resolveLocalCaBundle()) !== null && method_exists($driver, 'setHttpClient')) {
                $driver->setHttpClient(new Client(['verify' => $caBundle]));
            }

            $googleUser = $driver->user();
        } catch (Throwable $exception) {
            Log::warning('Google OAuth callback gagal.', ['message' => $exception->getMessage()]);

            $fallbackRoute = $intent === 'login' ? 'login' : 'register';
            $params = $intent === 'register' ? ['role' => $role] : [];

            return redirect()
                ->route($fallbackRoute, $params)
                ->with('error', 'Autentikasi Google dibatalkan atau gagal. Silakan coba lagi.');
        }

        $email = strtolower(trim((string) $googleUser->getEmail()));
        $googleId = (string) $googleUser->getId();
        $name = trim((string) $googleUser->getName());
        $avatar = $googleUser->getAvatar();

        if ($email === '') {
            return redirect()
                ->route('register', ['role' => $role])
                ->with('error', 'Akun Google Anda tidak membagikan alamat email. Silakan coba akun Google lain.');
        }

        $existingUser = User::query()
            ->where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($existingUser !== null) {
            return $this->loginExistingGoogleUser($request, $existingUser, $googleId, $avatar);
        }

        // Akun baru via Google: email otomatis terverifikasi, lanjut ke Langkah 2 (Lengkapi Biodata)
        $request->session()->put('registration_draft', [
            'source'         => 'google',
            'role'           => $role,
            'name'           => $name !== '' ? $name : strstr($email, '@', true),
            'email'          => $email,
            'google_id'      => $googleId,
            'google_avatar'  => $avatar,
            'email_verified' => true,
        ]);

        return redirect()->route('register.biodata');
    }

    /**
     * Masuk untuk pengguna yang sudah terdaftar sebelumnya menggunakan akun Google.
     */
    private function loginExistingGoogleUser(
        Request $request,
        User $user,
        string $googleId,
        ?string $avatar
    ): RedirectResponse {
        $updates = [];

        if (empty($user->google_id)) {
            $updates['google_id'] = $googleId;
        }
        if ($avatar !== null && $user->google_avatar !== $avatar) {
            $updates['google_avatar'] = $avatar;
        }
        if ($user->email_verified_at === null) {
            $updates['email_verified_at'] = now();
        }
        if ($updates !== []) {
            $user->forceFill($updates)->save();
        }

        if ($user->status_akun === 'menunggu') {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akun Anda sedang menunggu persetujuan admin. Harap tunggu konfirmasi melalui email.']);
        }

        if ($user->status_akun === 'ditolak') {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akun Anda telah ditolak. Silakan hubungi administrator untuk informasi lebih lanjut.']);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $request->session()->forget('registration_draft');
        $this->rememberedAccounts->remember($request, $user, 'google', true);

        return match ($user->role) {
            'admin'         => redirect()->route('admin.dashboard'),
            'penyelenggara' => redirect()->route('penyelenggara.dashboard'),
            'peserta'       => redirect()->route('peserta.dashboard'),
            default         => redirect()->route('home'),
        };
    }

    /**
     * Pastikan kredensial Google OAuth di .env sudah diisi dengan nilai asli.
     */
    private function isGoogleConfigured(): bool
    {
        $clientId = trim((string) config('services.google.client_id'));
        $clientSecret = trim((string) config('services.google.client_secret'));

        $placeholders = ['', 'your-google-client-id', 'your-google-client-secret'];

        return ! in_array($clientId, $placeholders, true)
            && ! in_array($clientSecret, $placeholders, true);
    }

    /**
     * Gunakan bundle sertifikat CA milik Laragon secara otomatis di environment lokal
     * apabila php.ini belum mengatur curl.cainfo maupun openssl.cafile.
     */
    private function resolveLocalCaBundle(): ?string
    {
        if (! app()->isLocal()) {
            return null;
        }

        if (! empty(ini_get('curl.cainfo')) || ! empty(ini_get('openssl.cafile'))) {
            return null;
        }

        foreach (['C:\\laragon\\etc\\ssl\\cacert.pem', 'D:\\laragon\\etc\\ssl\\cacert.pem'] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
