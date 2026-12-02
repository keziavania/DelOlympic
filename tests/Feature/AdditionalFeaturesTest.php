<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\User;
use App\Notifications\ResetPasswordIndonesian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AdditionalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createOrganizer(): User
    {
        return User::create([
            'name' => 'Ketua Panitia',
            'email' => 'ketua.panitia@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
            'status_akun' => 'aktif',
            'phone' => '081234567890',
            'institution_name' => 'Himpunan Mahasiswa IT Del',
            'institution_type' => 'Perguruan Tinggi',
            'position' => 'Ketua',
            'institution_address' => 'Sitoluama, Laguboti',
        ]);
    }

    private function createPeserta(): User
    {
        return User::create([
            'name' => 'Rina Hutabarat',
            'email' => 'rina.hutabarat@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'status_akun' => 'aktif',
            'phone' => '081299990000',
            'nisn' => '0071112223',
            'gender' => 'Perempuan',
            'school_name' => 'SMAN 1 Laguboti',
            'education_level' => 'SMA',
            'grade' => 'Kelas XI',
            'city' => 'Kabupaten Toba',
            'province' => 'Sumatera Utara',
        ]);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Utama',
            'email' => 'admin.utama@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);
    }

    private function createApprovedCompetition(User $organizer, bool $published = true): Competition
    {
        return Competition::create([
            'user_id' => $organizer->id,
            'slug' => 'del-olympiad-2026',
            'title' => 'Del Olympiad 2026',
            'short_title' => 'DO 2026',
            'organizer' => $organizer->institution_name,
            'category' => 'sains',
            'category_label' => 'Matematika & Sains',
            'participation_type' => 'individu',
            'min_team_members' => 1,
            'max_team_members' => 1,
            'education_levels' => ['SMA', 'SMK'],
            'education_label' => 'SMA / SMK',
            'status' => 'buka',
            'approval_status' => 'disetujui',
            'is_published' => $published,
            'registration_fee' => 50000,
            'fee_unit' => 'Peserta',
            'quota' => 200,
            'description' => 'Kompetisi akademik tingkat nasional di Institut Teknologi Del.',
            'branches' => ['Matematika', 'Fisika'],
        ]);
    }

    public function test_organizer_can_publish_result_score_and_certificate_code_for_verified_participant(): void
    {
        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $competition = $this->createApprovedCompetition($organizer);

        $unverified = CompetitionRegistration::create([
            'user_id' => $peserta->id,
            'competition_id' => $competition->id,
            'registration_number' => 'DEL-DO-2026-0001',
            'branch' => 'Matematika',
            'status' => 'menunggu_verifikasi',
        ]);

        // Belum terverifikasi -> ditolak dengan pesan error
        $this->actingAs($organizer)
            ->post(route('penyelenggara.participants.result', $unverified), [
                'result_status' => 'juara_1',
                'score' => 97.5,
            ])
            ->assertSessionHas('error');

        // Ubah ke terverifikasi lalu terbitkan hasil & sertifikat otomatis
        $unverified->update(['status' => 'terverifikasi', 'verified_at' => now()]);

        $this->actingAs($organizer)
            ->post(route('penyelenggara.participants.result', $unverified), [
                'result_status' => 'juara_1',
                'score' => 97.5,
                'certificate_code' => '',
            ])
            ->assertRedirect(route('penyelenggara.participants.show', $unverified));

        $unverified->refresh();
        $this->assertSame('juara_1', $unverified->result_status);
        $this->assertSame('97.50', $unverified->score);
        $this->assertNotEmpty($unverified->certificate_code);
        $this->assertStringStartsWith('CERT-DO2026-', $unverified->certificate_code);

        // Terhubung ke halaman Sertifikat & Hasil peserta
        $this->actingAs($peserta)
            ->get(route('peserta.certificates'))
            ->assertOk()
            ->assertSee('Juara 1 (Medali Emas)')
            ->assertSee('97.50')
            ->assertSee($unverified->certificate_code);
    }

    public function test_organizer_can_update_schedule_and_publish_pinned_announcement(): void
    {
        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $competition = $this->createApprovedCompetition($organizer);

        $this->actingAs($organizer)
            ->put(route('penyelenggara.competitions.schedule.update', $competition), [
                'status' => 'buka',
                'registration_start' => '2026-10-01',
                'registration_end' => '2026-12-20',
                'technical_meeting_date' => '2026-12-22',
                'event_date' => '2026-12-26',
                'final_date' => '2027-01-05',
                'venue_name' => 'Gedung Serbaguna IT Del',
                'total_prize_summary' => 'Rp 20.000.000 + Trophy',
                'group_link' => 'https://chat.whatsapp.com/test-group',
                'exam_link' => 'https://cbt.delolympic.id/do-2026',
            ])
            ->assertRedirect();

        $competition->refresh();
        $this->assertSame('Gedung Serbaguna IT Del', $competition->venue_name);
        $this->assertCount(4, $competition->timeline);

        $this->actingAs($organizer)
            ->post(route('penyelenggara.announcements.store'), [
                'competition_id' => $competition->id,
                'title' => 'Simulasi Ujian CBT Dibuka',
                'category' => 'jadwal',
                'body' => 'Silakan seluruh peserta terverifikasi mengikuti simulasi CBT pada tanggal 22 Desember.',
                'is_pinned' => '1',
            ])
            ->assertRedirect();

        $announcement = Announcement::where('title', 'Simulasi Ujian CBT Dibuka')->firstOrFail();
        $this->assertTrue($announcement->is_pinned);

        $this->actingAs($peserta)
            ->get(route('peserta.schedule'))
            ->assertOk()
            ->assertSee('Simulasi Ujian CBT Dibuka');
    }

    public function test_landing_page_dynamically_displays_published_competitions_and_announcements(): void
    {
        $organizer = $this->createOrganizer();
        $published = $this->createApprovedCompetition($organizer, true);

        Competition::create([
            'user_id' => $organizer->id,
            'slug' => 'draft-lomba',
            'title' => 'Lomba Belum Terbit',
            'short_title' => 'DRAFT 2026',
            'organizer' => $organizer->institution_name,
            'category' => 'teknologi',
            'category_label' => 'Teknologi',
            'education_levels' => ['SMA'],
            'education_label' => 'SMA',
            'status' => 'segera',
            'approval_status' => 'menunggu',
            'is_published' => false,
            'quota' => 50,
            'description' => 'Lomba yang masih menunggu persetujuan admin.',
        ]);

        Announcement::create([
            'competition_id' => $published->id,
            'title' => 'Pengumuman Resmi Landing Page',
            'body' => 'Pendaftaran gelombang pertama sudah resmi dibuka.',
            'category' => 'penting',
            'is_pinned' => true,
            'published_at' => now(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Del Olympiad 2026')
            ->assertSee('Pengumuman Resmi Landing Page')
            ->assertDontSee('Lomba Belum Terbit');
    }

    public function test_forgot_and_reset_password_flow_updates_user_password(): void
    {
        Notification::fake();
        $peserta = $this->createPeserta();

        $this->get(route('password.request'))->assertOk();

        $this->post(route('password.email'), [
            'email' => $peserta->email,
        ])->assertSessionHas('success');

        Notification::assertSentTo($peserta, ResetPasswordIndonesian::class);

        $token = Password::broker()->createToken($peserta);

        $this->get(route('password.reset', ['token' => $token, 'email' => $peserta->email]))
            ->assertOk();

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $peserta->email,
            'password' => 'PasswordBaru999',
            'password_confirmation' => 'PasswordBaru999',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('PasswordBaru999', $peserta->fresh()->password));
    }

    public function test_public_certificate_verification_finds_verified_certificates_and_rejects_invalid_codes(): void
    {
        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $competition = $this->createApprovedCompetition($organizer);

        CompetitionRegistration::create([
            'user_id' => $peserta->id,
            'competition_id' => $competition->id,
            'registration_number' => 'DEL-DO-2026-0099',
            'branch' => 'Fisika',
            'status' => 'terverifikasi',
            'verified_at' => now(),
            'result_status' => 'juara_2',
            'certificate_code' => 'CERT-DO-2026-0099',
        ]);

        $this->get(route('certificates.verify', ['kode' => 'cert-do-2026-0099']))
            ->assertOk()
            ->assertSee('Sertifikat Resmi Terverifikasi')
            ->assertSee('Rina Hutabarat')
            ->assertSee('Juara 2 (Medali Perak)');

        $this->get(route('certificates.verify', ['kode' => 'KODE-PALSU-123']))
            ->assertOk()
            ->assertSee('Kode Sertifikat Tidak Ditemukan');
    }

    public function test_csv_exports_work_for_organizer_participants_and_admin_organizers(): void
    {
        $organizer = $this->createOrganizer();
        $admin = $this->createAdmin();
        $peserta = $this->createPeserta();
        $competition = $this->createApprovedCompetition($organizer);

        CompetitionRegistration::create([
            'user_id' => $peserta->id,
            'competition_id' => $competition->id,
            'registration_number' => 'DEL-DO-2026-0077',
            'branch' => 'Matematika',
            'status' => 'terverifikasi',
            'verified_at' => now(),
        ]);

        $organizerExport = $this->actingAs($organizer)
            ->get(route('penyelenggara.participants.export'));

        $organizerExport->assertOk();
        $this->assertStringContainsString('text/csv', (string) $organizerExport->headers->get('content-type'));
        $organizerCsv = $organizerExport->streamedContent();
        $this->assertStringContainsString('DEL-DO-2026-0077', $organizerCsv);
        $this->assertStringContainsString('Rina Hutabarat', $organizerCsv);

        $adminExport = $this->actingAs($admin)
            ->get(route('admin.organizers.export'));

        $adminExport->assertOk();
        $adminCsv = $adminExport->streamedContent();
        $this->assertStringContainsString('Himpunan Mahasiswa IT Del', $adminCsv);
    }

    public function test_organizer_and_admin_can_update_profile_and_password(): void
    {
        $organizer = $this->createOrganizer();
        $admin = $this->createAdmin();

        // Salah kata sandi saat ini -> gagal validasi
        $this->actingAs($organizer)
            ->put(route('penyelenggara.profile.update'), [
                'name' => 'Ketua Panitia Baru',
                'phone' => '081200001111',
                'institution_name' => 'FITE IT Del',
                'institution_type' => 'Perguruan Tinggi',
                'position' => 'Ketua Pelaksana',
                'institution_address' => 'Laguboti',
                'current_password' => 'salah123',
                'new_password' => 'PasswordBaru888',
                'new_password_confirmation' => 'PasswordBaru888',
            ])
            ->assertSessionHasErrors('current_password');

        // Berhasil update profil & kata sandi penyelenggara
        $this->actingAs($organizer)
            ->put(route('penyelenggara.profile.update'), [
                'name' => 'Ketua Panitia Baru',
                'phone' => '081200001111',
                'institution_name' => 'FITE IT Del',
                'institution_type' => 'Perguruan Tinggi',
                'position' => 'Ketua Pelaksana',
                'institution_address' => 'Laguboti',
                'current_password' => 'password123',
                'new_password' => 'PasswordBaru888',
                'new_password_confirmation' => 'PasswordBaru888',
            ])
            ->assertRedirect(route('penyelenggara.profile'));

        $organizer->refresh();
        $this->assertSame('Ketua Panitia Baru', $organizer->name);
        $this->assertSame('FITE IT Del', $organizer->institution_name);
        $this->assertTrue(Hash::check('PasswordBaru888', $organizer->password));

        // Berhasil update profil admin
        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Admin Del Olympic',
                'phone' => '081377778888',
                'current_password' => 'password123',
                'new_password' => 'AdminBaru888',
                'new_password_confirmation' => 'AdminBaru888',
            ])
            ->assertRedirect(route('admin.profile'));

        $admin->refresh();
        $this->assertSame('Admin Del Olympic', $admin->name);
        $this->assertTrue(Hash::check('AdminBaru888', $admin->password));
    }
}
