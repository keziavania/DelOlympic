<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RealEmail implements ValidationRule
{
    /**
     * Daftar domain email sementara, palsu, atau contoh yang ditolak.
     *
     * @var array<int, string>
     */
    private const BLOCKED_DOMAINS = [
        'example.com',
        'example.org',
        'example.net',
        'test.com',
        'test.id',
        'testing.com',
        'invalid.com',
        'localhost',
        'local',
        'asdf.com',
        'aaa.com',
        'abc.com',
        'fake.com',
        'dummy.com',
        'mailinator.com',
        'yopmail.com',
        'yopmail.fr',
        'yopmail.net',
        'tempmail.com',
        'temp-mail.org',
        'temp-mail.io',
        'guerrillamail.com',
        'guerrillamail.net',
        'guerrillamail.org',
        'sharklasers.com',
        '10minutemail.com',
        '10minutemail.net',
        'throwaway.email',
        'trashmail.com',
        'fakeinbox.com',
        'dispostable.com',
        'getnada.com',
        'maildrop.cc',
        'mohmal.com',
        'emailondeck.com',
        'mintemail.com',
    ];

    /**
     * Validasi bahwa alamat email menggunakan domain asli dan aktif.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Format alamat email tidak valid.');

            return;
        }

        $email = strtolower(trim($value));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $fail('Format alamat email tidak valid.');

            return;
        }

        $parts = explode('@', $email);
        $domain = $parts[1] ?? '';

        if ($domain === '' || ! str_contains($domain, '.')) {
            $fail('Gunakan alamat email asli dengan domain yang valid (misalnya @gmail.com).');

            return;
        }

        $tld = substr(strrchr($domain, '.'), 1);
        if (strlen($tld) < 2) {
            $fail('Domain alamat email tidak valid.');

            return;
        }

        if (in_array($domain, self::BLOCKED_DOMAINS, true)) {
            $fail('Gunakan alamat email asli dan aktif, bukan email contoh atau email sementara.');

            return;
        }

        // Cek DNS MX/A untuk memastikan domain email benar-benar ada (dilewati di environment testing)
        if (! app()->environment('testing') && function_exists('checkdnsrr')) {
            $hasMailRecord = @checkdnsrr($domain, 'MX') || @checkdnsrr($domain, 'A');

            if (! $hasMailRecord && @checkdnsrr('gmail.com', 'MX')) {
                $fail('Domain email tidak ditemukan. Pastikan Anda menggunakan alamat email asli yang aktif.');
            }
        }
    }
}
