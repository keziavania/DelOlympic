<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailIndonesian extends VerifyEmail
{
    /**
     * Buat pesan email verifikasi berbahasa Indonesia untuk Del Olympic.
     */
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Verifikasi Alamat Email — Del Olympic')
            ->greeting('Halo!')
            ->line('Terima kasih telah mendaftar di Del Olympic — Institut Teknologi Del.')
            ->line('Silakan klik tombol di bawah ini untuk memverifikasi alamat email asli Anda agar akun dapat digunakan untuk mendaftar olimpiade.')
            ->action('Verifikasi Alamat Email', $url)
            ->line('Jika Anda tidak merasa membuat akun di Del Olympic, abaikan email ini.')
            ->salutation("Salam,\nTim Panitia Del Olympic");
    }
}
