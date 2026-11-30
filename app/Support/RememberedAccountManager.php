<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class RememberedAccountManager
{
    public const ACCOUNTS_COOKIE = 'del_remembered_accounts';

    public const TOKENS_COOKIE = 'del_quick_login_tokens';

    private const MAX_ACCOUNTS = 5;

    private const COOKIE_LIFETIME_MINUTES = 60 * 24 * 30; // 30 hari

    /**
     * Ambil daftar akun yang pernah masuk di perangkat ini (aman untuk ditampilkan di UI).
     *
     * @return list<array{
     *     id: int,
     *     name: string,
     *     email: string,
     *     role: string,
     *     avatar: ?string,
     *     provider: string,
     *     has_quick_login: bool,
     *     last_used_at: int
     * }>
     */
    public function getAccounts(Request $request): array
    {
        $rawAccounts = $this->decodeCookie($request, self::ACCOUNTS_COOKIE);
        $tokens = $this->getValidTokenMap($request);

        $accounts = [];
        foreach ($rawAccounts as $item) {
            if (! is_array($item) || empty($item['email']) || empty($item['id'])) {
                continue;
            }

            $email = strtolower(trim((string) $item['email']));
            if ($email === '') {
                continue;
            }

            $accounts[] = [
                'id'              => (int) $item['id'],
                'name'            => (string) ($item['name'] ?? $email),
                'email'           => $email,
                'role'            => (string) ($item['role'] ?? 'peserta'),
                'avatar'          => isset($item['avatar']) && is_string($item['avatar']) ? $item['avatar'] : null,
                'provider'        => in_array($item['provider'] ?? 'email', ['email', 'google'], true)
                    ? (string) $item['provider']
                    : 'email',
                'has_quick_login' => isset($tokens[$email]),
                'last_used_at'    => (int) ($item['last_used_at'] ?? 0),
            ];
        }

        usort($accounts, fn (array $a, array $b): int => $b['last_used_at'] <=> $a['last_used_at']);

        return array_slice($accounts, 0, self::MAX_ACCOUNTS);
    }

    /**
     * Simpan akun ke daftar perangkat ini setelah login/pendaftaran berhasil.
     */
    public function remember(Request $request, User $user, string $provider = 'email', bool $enableQuickLogin = true): void
    {
        $email = strtolower(trim((string) $user->email));
        if ($email === '') {
            return;
        }

        $existing = $this->decodeCookie($request, self::ACCOUNTS_COOKIE);
        $filtered = [];

        foreach ($existing as $item) {
            if (! is_array($item) || empty($item['email'])) {
                continue;
            }
            if (strtolower(trim((string) $item['email'])) === $email) {
                continue;
            }
            $filtered[] = $item;
        }

        array_unshift($filtered, [
            'id'           => $user->id,
            'name'         => $user->name,
            'email'        => $email,
            'role'         => $user->role,
            'avatar'       => $user->google_avatar,
            'provider'     => in_array($provider, ['email', 'google'], true) ? $provider : 'email',
            'last_used_at' => now()->timestamp,
        ]);

        $filtered = array_slice($filtered, 0, self::MAX_ACCOUNTS);
        $this->queueJsonCookie(self::ACCOUNTS_COOKIE, $filtered);

        $tokens = $this->getValidTokenMap($request);
        if ($enableQuickLogin) {
            $tokens[$email] = [
                'user_id'    => $user->id,
                'sig'        => $this->computeSignature($user),
                'expires_at' => now()->addDays(30)->timestamp,
            ];
        } else {
            unset($tokens[$email]);
        }

        // Pastikan hanya menyimpan token untuk akun yang masih ada di daftar
        $allowedEmails = array_column($filtered, 'email');
        $tokens = array_intersect_key($tokens, array_flip($allowedEmails));

        $this->queueJsonCookie(self::TOKENS_COOKIE, $tokens);
    }

    /**
     * Verifikasi token masuk cepat (HttpOnly + terenkripsi) untuk email yang dipilih dari dropdown.
     */
    public function resolveQuickLoginUser(Request $request, string $email): ?User
    {
        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail === '') {
            return null;
        }

        $tokens = $this->getValidTokenMap($request);
        $entry = $tokens[$normalizedEmail] ?? null;

        if (! is_array($entry) || empty($entry['user_id']) || empty($entry['sig'])) {
            return null;
        }

        $user = User::query()
            ->where('id', (int) $entry['user_id'])
            ->where('email', $normalizedEmail)
            ->first();

        if ($user === null) {
            return null;
        }

        $expectedSignature = $this->computeSignature($user);
        if (! hash_equals($expectedSignature, (string) $entry['sig'])) {
            return null;
        }

        return $user;
    }

    /**
     * Hapus satu akun tersimpan beserta token masuk cepatnya dari perangkat ini.
     */
    public function forget(Request $request, string $email): void
    {
        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail === '') {
            return;
        }

        $existing = $this->decodeCookie($request, self::ACCOUNTS_COOKIE);
        $remaining = array_values(array_filter(
            $existing,
            fn ($item): bool => is_array($item) && strtolower(trim((string) ($item['email'] ?? ''))) !== $normalizedEmail
        ));

        $tokens = $this->getValidTokenMap($request);
        unset($tokens[$normalizedEmail]);

        if ($remaining === []) {
            Cookie::queue(Cookie::forget(self::ACCOUNTS_COOKIE));
        } else {
            $this->queueJsonCookie(self::ACCOUNTS_COOKIE, $remaining);
        }

        if ($tokens === []) {
            Cookie::queue(Cookie::forget(self::TOKENS_COOKIE));
        } else {
            $this->queueJsonCookie(self::TOKENS_COOKIE, $tokens);
        }
    }

    /**
     * Hitung tanda tangan HMAC berbasis ID + hash kata sandi user.
     * Otomatis tidak berlaku jika user mengganti kata sandi.
     */
    private function computeSignature(User $user): string
    {
        $secret = (string) config('app.key');
        $payload = $user->id.'|'.strtolower((string) $user->email).'|'.(string) $user->password;

        return hash_hmac('sha256', $payload, $secret);
    }

    /**
     * Ambil map token yang masih valid (belum kedaluwarsa).
     *
     * @return array<string, array{user_id: int, sig: string, expires_at: int}>
     */
    private function getValidTokenMap(Request $request): array
    {
        $raw = $this->decodeCookie($request, self::TOKENS_COOKIE);
        $now = now()->timestamp;
        $valid = [];

        foreach ($raw as $email => $entry) {
            if (! is_string($email) || ! is_array($entry)) {
                continue;
            }

            $expiresAt = (int) ($entry['expires_at'] ?? 0);
            if ($expiresAt <= $now || empty($entry['user_id']) || empty($entry['sig'])) {
                continue;
            }

            $valid[strtolower(trim($email))] = [
                'user_id'    => (int) $entry['user_id'],
                'sig'        => (string) $entry['sig'],
                'expires_at' => $expiresAt,
            ];
        }

        return $valid;
    }

    /**
     * Decode JSON dari cookie Laravel yang sudah otomatis didekripsi oleh middleware.
     *
     * @return array<mixed>
     */
    private function decodeCookie(Request $request, string $name): array
    {
        $value = $request->cookie($name);
        if (! is_string($value) || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Antrekan cookie HttpOnly yang otomatis dienkripsi Laravel.
     *
     * @param  array<mixed>  $data
     */
    private function queueJsonCookie(string $name, array $data): void
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return;
        }

        Cookie::queue(cookie(
            name: $name,
            value: $json,
            minutes: self::COOKIE_LIFETIME_MINUTES,
            path: '/',
            domain: null,
            secure: (bool) config('session.secure', false),
            httpOnly: true,
            raw: false,
            sameSite: 'lax',
        ));
    }
}
