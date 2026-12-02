<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database dengan akun demo untuk tiap role.
     * 
     * Akun demo untuk testing:
     *   Admin       : admin@delolympic.id    / password123
     *   Penyelenggara: panitia@delolympic.id / password123
     *   Peserta     : peserta@delolympic.id  / password123
     */
    public function run(): void
    {
        // ========= AKUN ADMIN =========
        $admin = User::firstOrCreate(
            ['email' => 'admin@delolympic.id'],
            [
                'name'              => 'Administrator Del Olympic',
                'email_verified_at' => now(),
                'password'          => Hash::make('password123'),
                'role'              => 'admin',
                'status_akun'       => 'aktif',
            ]
        );
        if ($admin->email_verified_at === null) {
            $admin->forceFill(['email_verified_at' => now()])->save();
        }

        // ========= AKUN PENYELENGGARA =========
        $penyelenggara = User::firstOrCreate(
            ['email' => 'panitia@delolympic.id'],
            [
                'name'                => 'Panitia POSI IT Del',
                'email_verified_at'   => now(),
                'password'            => Hash::make('password123'),
                'role'                => 'penyelenggara',
                'status_akun'         => 'aktif',
                'phone'               => '081234567891',
                'institution_name'    => 'Institut Teknologi Del',
                'institution_type'    => 'Perguruan Tinggi',
                'position'            => 'Ketua Panitia Olimpiade',
                'institution_address' => 'Jl. Sisingamangaraja, Sitoluama, Laguboti, Kab. Toba',
            ]
        );
        if (empty($penyelenggara->institution_name) || $penyelenggara->email_verified_at === null) {
            $penyelenggara->forceFill([
                'email_verified_at'   => $penyelenggara->email_verified_at ?: now(),
                'status_akun'         => 'aktif',
                'phone'               => $penyelenggara->phone ?: '081234567891',
                'institution_name'    => $penyelenggara->institution_name ?: 'Institut Teknologi Del',
                'institution_type'    => $penyelenggara->institution_type ?: 'Perguruan Tinggi',
                'position'            => $penyelenggara->position ?: 'Ketua Panitia Olimpiade',
                'institution_address' => $penyelenggara->institution_address ?: 'Jl. Sisingamangaraja, Sitoluama, Laguboti, Kab. Toba',
            ])->save();
        }

        // ========= AKUN PESERTA =========
        $demoPeserta = User::firstOrCreate(
            ['email' => 'peserta@delolympic.id'],
            [
                'name'              => 'Budi Santoso',
                'email_verified_at' => now(),
                'password'          => Hash::make('password123'),
                'role'              => 'peserta',
                'status_akun'       => 'aktif',
                'phone'             => '081234567890',
                'nisn'              => '0071234567',
                'gender'            => 'Laki-laki',
                'school_name'       => 'SMA N 1 Laguboti',
                'education_level'   => 'SMA',
                'grade'             => 'Kelas XI',
                'city'              => 'Kabupaten Toba',
                'province'          => 'Sumatera Utara',
            ]
        );

        // Lengkapi biodata & verifikasi akun demo peserta jika sebelumnya kosong
        if (empty($demoPeserta->school_name) || $demoPeserta->email_verified_at === null) {
            $demoPeserta->update([
                'email_verified_at' => $demoPeserta->email_verified_at ?: now(),
                'phone'             => $demoPeserta->phone ?: '081234567890',
                'nisn'              => $demoPeserta->nisn ?: '0071234567',
                'gender'            => $demoPeserta->gender ?: 'Laki-laki',
                'school_name'       => $demoPeserta->school_name ?: 'SMA N 1 Laguboti',
                'education_level'   => $demoPeserta->education_level ?: 'SMA',
                'grade'             => $demoPeserta->grade ?: 'Kelas XI',
                'city'              => $demoPeserta->city ?: 'Kabupaten Toba',
                'province'          => $demoPeserta->province ?: 'Sumatera Utara',
            ]);
        }

        // ========= AKUN PESERTA (status menunggu, untuk testing) =========
        User::firstOrCreate(
            ['email' => 'pending@delolympic.id'],
            [
                'name'        => 'Akun Menunggu Approval',
                'password'    => Hash::make('password123'),
                'role'        => 'peserta',
                'status_akun' => 'menunggu',
            ]
        );

        $this->call(CompetitionSeeder::class);

        $this->command->info('✅ Seeder berhasil! Akun demo telah dibuat.');
        $this->command->table(
            ['Role', 'Email', 'Password', 'Status'],
            [
                ['Admin',         'admin@delolympic.id',   'password123', 'aktif'],
                ['Penyelenggara', 'panitia@delolympic.id', 'password123', 'aktif'],
                ['Peserta',       'peserta@delolympic.id', 'password123', 'aktif'],
                ['Peserta',       'pending@delolympic.id', 'password123', 'menunggu'],
            ]
        );
    }
}
