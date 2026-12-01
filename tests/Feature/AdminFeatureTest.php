<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_admin_role_and_reject_peserta_and_penyelenggara(): void
    {
        $peserta = User::create([
            'name' => 'Peserta Test',
            'email' => 'peserta.test@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'status_akun' => 'aktif',
        ]);

        $penyelenggara = User::create([
            'name' => 'Penyelenggara Test',
            'email' => 'panitia.test@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
            'status_akun' => 'aktif',
        ]);

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin.test@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        // Guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.organizers.index'))->assertRedirect(route('login'));
        $this->get(route('admin.competitions.index'))->assertRedirect(route('login'));

        // Peserta rejected with 403
        $this->actingAs($peserta)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($peserta)->get(route('admin.organizers.index'))->assertStatus(403);
        $this->actingAs($peserta)->get(route('admin.competitions.index'))->assertStatus(403);

        // Penyelenggara rejected with 403
        $this->actingAs($penyelenggara)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($penyelenggara)->get(route('admin.organizers.index'))->assertStatus(403);
        $this->actingAs($penyelenggara)->get(route('admin.competitions.index'))->assertStatus(403);

        // Admin allowed
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.organizers.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.competitions.index'))->assertStatus(200);
    }

    public function test_admin_dashboard_shows_aggregate_monitoring_counts(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin.monitor@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        User::create([
            'name' => 'Panitia Aktif',
            'email' => 'panitia.aktif@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
            'status_akun' => 'aktif',
        ]);

        User::create([
            'name' => 'Panitia Menunggu',
            'email' => 'panitia.menunggu@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
            'status_akun' => 'menunggu',
        ]);

        User::create([
            'name' => 'Peserta Satu',
            'email' => 'peserta.satu@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'status_akun' => 'aktif',
        ]);

        Competition::create([
            'slug' => 'lomba-pending-1',
            'title' => 'Olimpiade Sains Del',
            'short_title' => 'OSD 2026',
            'organizer' => 'IT Del',
            'category' => 'sains',
            'category_label' => 'Sains',
            'education_levels' => ['SMA'],
            'education_label' => 'SMA',
            'status' => 'segera',
            'approval_status' => 'menunggu',
            'is_published' => false,
            'quota' => 100,
            'description' => 'Deskripsi lengkap lomba olimpiade sains.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200)
            ->assertViewHas('totalCompetitions', 1)
            ->assertViewHas('activeOrganizers', 1)
            ->assertViewHas('totalParticipants', 1)
            ->assertViewHas('pendingOrganizersCount', 1)
            ->assertViewHas('pendingCompetitionsCount', 1);
    }

    public function test_admin_can_verify_reject_download_private_doc_and_rejected_organizer_can_reapply(): void
    {
        Storage::fake('local');

        $admin = User::create([
            'name' => 'Admin Verifier',
            'email' => 'admin.verif@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $docPath = Storage::disk('local')->putFile('organizer-documents', UploadedFile::fake()->create('sk-lembaga.pdf', 100, 'application/pdf'));

        $organizer = User::create([
            'name' => 'Ketua Panitia',
            'email' => 'calon.panitia@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
            'status_akun' => 'menunggu',
            'institution_name' => 'Himpunan Mahasiswa IT Del',
            'institution_type' => 'Perguruan Tinggi',
            'position' => 'Ketua',
            'institution_address' => 'Sitoluama, Laguboti',
            'phone' => '081234567890',
            'legal_document_path' => $docPath,
        ]);

        // Unapproved organizer cannot login
        $this->post(route('login.post'), [
            'email' => 'calon.panitia@gmail.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin views organizer detail and private document
        $this->actingAs($admin)->get(route('admin.organizers.show', $organizer))
            ->assertStatus(200)
            ->assertSee('Himpunan Mahasiswa IT Del');

        $this->actingAs($admin)->get(route('admin.organizers.document', $organizer))
            ->assertStatus(200);

        // Reject without reason fails validation
        $this->actingAs($admin)->post(route('admin.organizers.reject', $organizer), [
            'rejection_reason' => '',
        ])->assertSessionHasErrors('rejection_reason');

        // Reject with reason succeeds
        $this->actingAs($admin)->post(route('admin.organizers.reject', $organizer), [
            'rejection_reason' => 'Scan SK lembaga buram dan belum ditandatangani.',
        ])->assertRedirect(route('admin.organizers.show', $organizer));

        $organizer->refresh();
        $this->assertSame('ditolak', $organizer->status_akun);
        $this->assertSame('Scan SK lembaga buram dan belum ditandatangani.', $organizer->rejection_reason);
        $this->assertSame($admin->id, $organizer->verified_by);
        $this->assertNotNull($organizer->verified_at);

        // Rejected organizer sees rejection reason when attempting login
        $this->post(route('logout'));
        $this->post(route('login.post'), [
            'email' => 'calon.panitia@gmail.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email')
            ->assertSessionHas('rejected_reapply_url');

        // Rejected organizer can re-register with the same email
        $this->post(route('register.step1'), [
            'role' => 'penyelenggara',
            'name' => 'Ketua Panitia Baru',
            'email' => 'calon.panitia@gmail.com',
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
            'terms' => '1',
        ])->assertRedirect(route('register.biodata'));

        $this->post(route('register.complete'), [
            'institution_name' => 'Himpunan Mahasiswa IT Del Revisi',
            'institution_type' => 'Perguruan Tinggi',
            'position' => 'Ketua Pelaksana',
            'institution_address' => 'Sitoluama, Laguboti, Toba',
            'phone' => '081234567899',
            'legal_document' => UploadedFile::fake()->create('sk-baru.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('login'));

        $organizer->refresh();
        $this->assertSame('menunggu', $organizer->status_akun);
        $this->assertNull($organizer->rejection_reason);
        $this->assertSame('Himpunan Mahasiswa IT Del Revisi', $organizer->institution_name);
        $this->assertTrue(Hash::check('PasswordBaru123', $organizer->password));

        // Admin approves organizer
        $this->actingAs($admin)->post(route('admin.organizers.approve', $organizer))
            ->assertRedirect(route('admin.organizers.show', $organizer));

        $organizer->refresh();
        $this->assertSame('aktif', $organizer->status_akun);

        // Approved organizer can now login
        $this->post(route('logout'));
        $this->post(route('login.post'), [
            'email' => 'calon.panitia@gmail.com',
            'password' => 'PasswordBaru123',
        ])->assertRedirect(route('penyelenggara.dashboard'));
        $this->assertAuthenticatedAs($organizer);
    }

    public function test_admin_can_reject_with_notification_and_approve_competition_for_publish(): void
    {
        Storage::fake('local');

        $admin = User::create([
            'name' => 'Admin Lomba',
            'email' => 'admin.lomba@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $organizer = User::create([
            'name' => 'Panitia Lomba',
            'email' => 'panitia.lomba@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
            'status_akun' => 'aktif',
            'institution_name' => 'FITE IT Del',
        ]);

        $juknisPath = Storage::disk('local')->putFile('juknis', UploadedFile::fake()->create('juknis.pdf', 150, 'application/pdf'));

        $competition = Competition::create([
            'user_id' => $organizer->id,
            'slug' => 'del-coding-2026',
            'title' => 'Del Coding Competition 2026',
            'short_title' => 'DCC 2026',
            'organizer' => 'FITE IT Del',
            'category' => 'informatika',
            'category_label' => 'Informatika',
            'education_levels' => ['SMA', 'SMK'],
            'education_label' => 'SMA, SMK',
            'status' => 'segera',
            'approval_status' => 'menunggu',
            'is_published' => false,
            'registration_fee' => 50000,
            'fee_unit' => 'Peserta',
            'quota' => 250,
            'description' => 'Proposal lomba pemrograman tingkat nasional.',
            'branches' => ['Competitive Programming', 'UI/UX Design'],
            'requirements' => ['Siswa aktif SMA/SMK'],
            'juknis_path' => $juknisPath,
        ]);

        // Admin views competition detail & private juknis
        $this->actingAs($admin)->get(route('admin.competitions.show', $competition))
            ->assertStatus(200)
            ->assertSee('Del Coding Competition 2026')
            ->assertSee('Competitive Programming');

        $this->actingAs($admin)->get(route('admin.competitions.juknis', $competition))
            ->assertStatus(200);

        // Reject requires revision_notes
        $this->actingAs($admin)->post(route('admin.competitions.reject', $competition), [
            'revision_notes' => '',
        ])->assertSessionHasErrors('revision_notes');

        // Reject saves reviewer, timestamp, notes, and sends database notification
        $this->actingAs($admin)->post(route('admin.competitions.reject', $competition), [
            'revision_notes' => 'Mohon lengkapi jadwal pelaksanaan dan tautan juknis resmi.',
        ])->assertRedirect(route('admin.competitions.show', $competition));

        $competition->refresh();
        $this->assertSame('ditolak', $competition->approval_status);
        $this->assertFalse($competition->is_published);
        $this->assertSame('Mohon lengkapi jadwal pelaksanaan dan tautan juknis resmi.', $competition->revision_notes);
        $this->assertSame($admin->id, $competition->reviewed_by);
        $this->assertNotNull($competition->reviewed_at);

        // Organizer sees rejection notification on dashboard and cannot publish rejected competition
        $this->actingAs($organizer)->get(route('penyelenggara.dashboard'))
            ->assertStatus(200)
            ->assertSee('Mohon lengkapi jadwal pelaksanaan dan tautan juknis resmi.');

        $this->actingAs($organizer)->post(route('penyelenggara.competitions.publish', $competition))
            ->assertSessionHas('error');

        // Organizer edits and resubmits
        $this->actingAs($organizer)->put(route('penyelenggara.competitions.update', $competition), [
            'title' => 'Del Coding Competition 2026 (Revisi)',
            'description' => 'Proposal lomba pemrograman tingkat nasional dengan jadwal lengkap.',
            'quota' => 300,
            'registration_fee' => 50000,
        ])->assertRedirect(route('penyelenggara.dashboard'));

        $competition->refresh();
        $this->assertSame('menunggu', $competition->approval_status);
        $this->assertNull($competition->revision_notes);

        // Admin approves competition
        $this->actingAs($admin)->post(route('admin.competitions.approve', $competition))
            ->assertRedirect(route('admin.competitions.show', $competition));

        $competition->refresh();
        $this->assertSame('disetujui', $competition->approval_status);
        $this->assertSame($admin->id, $competition->reviewed_by);

        // Organizer can now publish approved competition
        $this->actingAs($organizer)->post(route('penyelenggara.competitions.publish', $competition))
            ->assertRedirect(route('penyelenggara.dashboard'));

        $competition->refresh();
        $this->assertTrue($competition->is_published);
        $this->assertSame('buka', $competition->status);
    }
}
