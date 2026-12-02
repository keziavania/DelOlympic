<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordIndonesian extends ResetPassword
{
    /**
     * Buat email atur ulang kata sandi berbahasa Indonesia untuk Del Olympic.
     */
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi — Del Olympic')
            ->greeting('Halo!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Del Olympic Anda.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line('Tautan atur ulang kata sandi ini akan kedaluwarsa dalam 60 menit.')
            ->line('Jika Anda tidak merasa meminta atur ulang kata sandi, abaikan email ini.')
            ->salutation("Salam,\nTim Panitia Del Olympic");
    }
}
