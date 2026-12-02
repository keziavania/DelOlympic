<?php

namespace App\Http\Controllers;

use App\Models\CompetitionRegistration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateVerificationController extends Controller
{
    /**
     * Halaman publik untuk memverifikasi keaslian kode E-Sertifikat Del Olympic.
     */
    public function index(Request $request): View
    {
        $code = trim((string) $request->query('kode', ''));
        $registration = null;

        if ($code !== '') {
            $normalized = strtoupper($code);
            $registration = CompetitionRegistration::with(['user', 'competition'])
                ->where('status', 'terverifikasi')
                ->where(function ($query) use ($normalized): void {
                    $query->whereRaw('UPPER(certificate_code) = ?', [$normalized])
                        ->orWhereRaw('UPPER(registration_number) = ?', [$normalized]);
                })
                ->first();
        }

        return view('certificates.verify', [
            'code' => $code,
            'registration' => $registration,
        ]);
    }
}
