<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class EmailVerificationController extends Controller
{
    /**
     * Tampilkan halaman pemberitahuan verifikasi email.
     */
    public function notice(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectByRole($user);
        }

        return view('auth.verify-email', [
            'user' => $user,
        ]);
    }

    /**
     * Proses link verifikasi email yang diklik pengguna.
     */
    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            $request->fulfill();
        }

        return $this->redirectByRole($user)->with(
            'success',
            'Email Anda berhasil diverifikasi! Selamat datang di Del Olympic.'
        );
    }

    /**
     * Kirim ulang email verifikasi ke alamat email pengguna.
     */
    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectByRole($user);
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            Log::warning('Gagal mengirim ulang email verifikasi.', [
                'email'   => $user->email,
                'message' => $exception->getMessage(),
            ]);

            return back()->with(
                'error',
                'Email verifikasi gagal dikirim. Pastikan pengaturan SMTP (MAIL_USERNAME & MAIL_PASSWORD) di file .env sudah benar.'
            );
        }

        return back()->with(
            'success',
            'Link verifikasi baru telah dikirim ke ' . $user->email . '. Periksa kotak masuk atau folder Spam Anda.'
        );
    }

    /**
     * Arahkan pengguna ke dashboard sesuai peran.
     */
    private function redirectByRole($user): RedirectResponse
    {
        return match ($user->role) {
            'admin'         => redirect()->route('admin.dashboard'),
            'penyelenggara' => redirect()->route('penyelenggara.dashboard'),
            'peserta'       => redirect()->route('peserta.dashboard'),
            default         => redirect()->route('home'),
        };
    }
}
