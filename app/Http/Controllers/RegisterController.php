<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\RealEmail;
use App\Support\RememberedAccountManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class RegisterController extends Controller
{
    public function __construct(
        private readonly RememberedAccountManager $rememberedAccounts
    ) {}
    /**
     * Tampilkan halaman pendaftaran akun (Langkah 1: Pilihan Peran & Buat Akun).
     */
    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        $draft = $request->session()->get('registration_draft');
        $selectedRole = $request->query('role');

        if (! in_array($selectedRole, ['peserta', 'penyelenggara'], true)) {
            $selectedRole = is_array($draft) && in_array($draft['role'] ?? null, ['peserta', 'penyelenggara'], true)
                ? $draft['role']
                : null;
        }

        return view('auth.register', [
            'selectedRole' => $selectedRole,
            'draft'        => is_array($draft) && ($draft['source'] ?? null) === 'email' ? $draft : null,
        ]);
    }

    /**
     * Proses Langkah 1: validasi akun (Nama, Email Asli, Kata Sandi) dan lanjut ke Langkah 2.
     */
    public function storeStepOne(Request $request): RedirectResponse
    {
        $role = $request->input('role', 'peserta');

        $emailUniqueRule = $role === 'penyelenggara'
            ? Rule::unique('users', 'email')->where(function ($query): void {
                $query->where(function ($q): void {
                    $q->where('role', '!=', 'penyelenggara')
                        ->orWhere('status_akun', '!=', 'ditolak');
                });
            })
            : Rule::unique('users', 'email');

        $validated = $request->validate([
            'role'     => ['required', 'string', 'in:peserta,penyelenggara'],
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', new RealEmail, $emailUniqueRule],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms'    => ['accepted'],
        ], [
            'role.required'      => 'Silakan pilih peran pendaftaran terlebih dahulu.',
            'role.in'            => 'Peran yang dipilih tidak valid.',
            'name.required'      => $role === 'penyelenggara'
                ? 'Nama lengkap penanggung jawab wajib diisi.'
                : 'Nama lengkap wajib diisi.',
            'name.max'           => 'Nama maksimal 255 karakter.',
            'email.required'     => 'Email aktif wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.max'          => 'Alamat email terlalu panjang.',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan masuk ke akun Anda.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'terms.accepted'     => 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi.',
        ]);

        $request->session()->put('registration_draft', [
            'source'         => 'email',
            'role'           => $validated['role'],
            'name'           => trim($validated['name']),
            'email'          => strtolower(trim($validated['email'])),
            'password_hash'  => Hash::make($validated['password']),
            'email_verified' => false,
        ]);

        return redirect()->route('register.biodata');
    }

    /**
     * Tampilkan halaman Langkah 2: Lengkapi Biodata Siswa / Data Lembaga.
     */
    public function showBiodata(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser(Auth::user());
        }

        $draft = $request->session()->get('registration_draft');

        if (! is_array($draft) || empty($draft['email']) || empty($draft['role'])) {
            return redirect()
                ->route('register')
                ->with('error', 'Silakan lengkapi langkah pembuatan akun terlebih dahulu.');
        }

        return view('auth.register-biodata', [
            'draft' => $draft,
        ]);
    }

    /**
     * Proses Langkah 2: simpan akun beserta biodata lengkap ke database.
     */
    public function completeRegistration(Request $request): RedirectResponse
    {
        $draft = $request->session()->get('registration_draft');

        if (! is_array($draft) || empty($draft['email']) || empty($draft['role'])) {
            return redirect()
                ->route('register')
                ->with('error', 'Sesi pendaftaran berakhir. Silakan ulangi dari langkah pertama.');
        }

        $role = $draft['role'];
        $isGoogle = ($draft['source'] ?? 'email') === 'google';

        $existingUser = User::where('email', $draft['email'])->first();

        if ($existingUser !== null && ! ($role === 'penyelenggara' && $existingUser->role === 'penyelenggara' && $existingUser->status_akun === 'ditolak')) {
            $request->session()->forget('registration_draft');

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Alamat email ini sudah terdaftar. Silakan langsung masuk ke akun Anda.']);
        }

        if ($role === 'peserta') {
            $validated = $request->validate([
                'school_name'     => ['required', 'string', 'max:255'],
                'education_level' => ['required', 'string', 'in:SD,SMP,SMA,SMK,Lainnya'],
                'grade'           => ['required', 'string', 'max:20'],
                'gender'          => ['required', 'string', 'in:Laki-laki,Perempuan'],
                'city'            => ['required', 'string', 'max:100'],
                'nisn'            => ['nullable', 'string', 'max:20'],
                'phone'           => ['required', 'string', 'max:30'],
            ], [
                'school_name.required'     => 'Asal sekolah wajib diisi.',
                'education_level.required' => 'Jenjang pendidikan wajib dipilih.',
                'grade.required'           => 'Kelas wajib diisi.',
                'gender.required'          => 'Jenis kelamin wajib dipilih.',
                'city.required'            => 'Kabupaten / Kota wajib diisi.',
                'phone.required'           => 'Nomor WhatsApp aktif wajib diisi.',
            ]);
        } else {
            $validated = $request->validate([
                'institution_name'    => ['required', 'string', 'max:255'],
                'institution_type'    => ['required', 'string', 'max:100'],
                'position'            => ['required', 'string', 'max:100'],
                'institution_address' => ['required', 'string'],
                'institution_website' => ['nullable', 'url', 'max:255'],
                'document_link'       => ['nullable', 'url', 'max:500'],
                'legal_document'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'phone'               => ['required', 'string', 'max:30'],
            ], [
                'institution_name.required'    => 'Nama lembaga / penyelenggara wajib diisi.',
                'institution_type.required'    => 'Jenis lembaga wajib dipilih.',
                'position.required'            => 'Jabatan penanggung jawab wajib diisi.',
                'institution_address.required' => 'Alamat lengkap kantor / institusi wajib diisi.',
                'institution_website.url'      => 'Format URL website tidak valid (awalan https://).',
                'document_link.url'            => 'Format tautan dokumen tidak valid (awalan https://).',
                'legal_document.mimes'         => 'Berkas legalitas harus berformat PDF, JPG, JPEG, atau PNG.',
                'legal_document.max'           => 'Ukuran berkas legalitas maksimal 5 MB.',
                'phone.required'               => 'Nomor WhatsApp aktif wajib diisi.',
            ]);
        }

        $userData = [
            'name'              => $draft['name'],
            'email'             => $draft['email'],
            'email_verified_at' => $isGoogle ? now() : null,
            'google_id'         => $isGoogle ? ($draft['google_id'] ?? null) : null,
            'google_avatar'     => $isGoogle ? ($draft['google_avatar'] ?? null) : null,
            'password'          => $isGoogle ? Hash::make(Str::random(32)) : $draft['password_hash'],
            'role'              => $role,
            'status_akun'       => $role === 'penyelenggara' ? 'menunggu' : 'aktif',
            'rejection_reason'  => null,
            'verified_by'       => null,
            'verified_at'       => null,
            'phone'             => trim($validated['phone']),
        ];

        if ($role === 'peserta') {
            $userData['school_name']     = trim($validated['school_name']);
            $userData['education_level'] = trim($validated['education_level']);
            $userData['grade']           = trim($validated['grade']);
            $userData['gender']          = $validated['gender'];
            $userData['city']            = trim($validated['city']);
            $userData['nisn']            = ! empty($validated['nisn']) ? trim($validated['nisn']) : null;
        } else {
            $userData['institution_name']    = trim($validated['institution_name']);
            $userData['institution_type']    = trim($validated['institution_type']);
            $userData['position']            = trim($validated['position']);
            $userData['institution_address'] = trim($validated['institution_address']);
            $userData['institution_website'] = ! empty($validated['institution_website']) ? trim($validated['institution_website']) : null;
            $userData['document_link']       = ! empty($validated['document_link']) ? trim($validated['document_link']) : null;

            if ($request->hasFile('legal_document')) {
                if ($existingUser?->legal_document_path) {
                    Storage::disk('local')->delete($existingUser->legal_document_path);
                }
                $userData['legal_document_path'] = $request->file('legal_document')->store('organizer-documents', 'local');
            }
        }

        if ($existingUser !== null) {
            $existingUser->update($userData);
            $user = $existingUser->fresh();
        } else {
            $user = User::create($userData);
        }
        $request->session()->forget('registration_draft');

        if ($role === 'penyelenggara') {
            if (! $isGoogle) {
                $this->sendVerificationSafely($user);
            }

            return redirect()->route('login')->with(
                'success',
                'Pendaftaran Penyelenggara berhasil dikirim! Akun Anda sedang dalam proses verifikasi tim admin Del Olympic.'
            );
        }

        // Peserta via Google: langsung masuk dashboard karena email sudah terverifikasi Google
        if ($isGoogle) {
            Auth::login($user, true);
            $request->session()->regenerate();
            $this->rememberedAccounts->remember($request, $user, 'google', true);

            return redirect()->route('peserta.dashboard')->with(
                'success',
                'Pendaftaran berhasil! Akun Google Anda telah terverifikasi dan siap mengikuti olimpiade.'
            );
        }

        // Peserta via email manual: kirim link verifikasi dan arahkan ke halaman verifikasi email
        $mailSent = $this->sendVerificationSafely($user);

        Auth::login($user);
        $request->session()->regenerate();
        $this->rememberedAccounts->remember($request, $user, 'email', true);

        $redirect = redirect()->route('verification.notice');

        if (! $mailSent) {
            return $redirect->with(
                'error',
                'Akun berhasil dibuat, namun email verifikasi belum terkirim karena konfigurasi SMTP di file .env belum lengkap. Lengkapi pengaturan SMTP lalu klik Kirim Ulang.'
            );
        }

        return $redirect->with(
            'success',
            'Akun berhasil dibuat! Silakan cek inbox atau folder Spam di ' . $user->email . ' untuk memverifikasi email Anda.'
        );
    }

    /**
     * Kirim email verifikasi dengan penanganan error agar tidak crash bila SMTP lokal belum diatur.
     */
    private function sendVerificationSafely(User $user): bool
    {
        try {
            $user->sendEmailVerificationNotification();

            return true;
        } catch (Throwable $exception) {
            Log::warning('Gagal mengirim email verifikasi pendaftaran.', [
                'email'   => $user->email,
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Arahkan pengguna yang sudah login ke halaman sesuai role & status verifikasi.
     */
    private function redirectAuthenticatedUser(User $user): RedirectResponse
    {
        if ($user->role === 'peserta' && ! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return match ($user->role) {
            'admin'         => redirect()->route('admin.dashboard'),
            'penyelenggara' => redirect()->route('penyelenggara.dashboard'),
            'peserta'       => redirect()->route('peserta.dashboard'),
            default         => redirect()->route('home'),
        };
    }
}
