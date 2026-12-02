<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Halaman profil & pengaturan keamanan akun Penyelenggara.
     */
    public function showOrganizerProfile(): View
    {
        return view('penyelenggara.profile', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Simpan perubahan profil lembaga dan kata sandi Penyelenggara.
     */
    public function updateOrganizerProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'institution_name' => ['required', 'string', 'max:255'],
            'institution_type' => ['required', 'string', 'max:100'],
            'position' => ['required', 'string', 'max:100'],
            'institution_address' => ['required', 'string'],
            'institution_website' => ['nullable', 'url', 'max:255'],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama penanggung jawab wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'institution_name.required' => 'Nama lembaga wajib diisi.',
            'institution_type.required' => 'Jenis lembaga wajib dipilih.',
            'position.required' => 'Jabatan wajib diisi.',
            'institution_address.required' => 'Alamat institusi wajib diisi.',
            'institution_website.url' => 'Format website harus diawali https:// atau http://.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $updateData = [
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'institution_name' => trim($validated['institution_name']),
            'institution_type' => trim($validated['institution_type']),
            'position' => trim($validated['position']),
            'institution_address' => trim($validated['institution_address']),
            'institution_website' => ! empty($validated['institution_website']) ? trim($validated['institution_website']) : null,
        ];

        if (($hashedPassword = $this->resolvePasswordUpdate($request, $user)) !== null) {
            $updateData['password'] = $hashedPassword;
        }

        $user->update($updateData);

        return redirect()
            ->route('penyelenggara.profile')
            ->with('success', 'Profil penyelenggara dan keamanan akun berhasil diperbarui.');
    }

    /**
     * Halaman profil & pengaturan keamanan akun Admin.
     */
    public function showAdminProfile(): View
    {
        return view('admin.profile', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Simpan perubahan profil dan kata sandi Admin.
     */
    public function updateAdminProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $updateData = [
            'name' => trim($validated['name']),
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
        ];

        if (($hashedPassword = $this->resolvePasswordUpdate($request, $user)) !== null) {
            $updateData['password'] = $hashedPassword;
        }

        $user->update($updateData);

        return redirect()
            ->route('admin.profile')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }

    /**
     * Validasi kata sandi saat ini apabila pengguna ingin mengganti kata sandi.
     */
    private function resolvePasswordUpdate(Request $request, User $user): ?string
    {
        $newPassword = (string) $request->input('new_password', '');
        if ($newPassword === '') {
            return null;
        }

        $currentPassword = (string) $request->input('current_password', '');
        if ($currentPassword === '' || ! Hash::check($currentPassword, (string) $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Kata sandi saat ini wajib diisi dan harus sesuai.',
            ]);
        }

        return Hash::make($newPassword);
    }
}
