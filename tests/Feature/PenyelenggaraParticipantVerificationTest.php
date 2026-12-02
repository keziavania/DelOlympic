<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\User;
use App\Notifications\ParticipantVerificationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PenyelenggaraParticipantVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createOrganizer(string $email = 'panitia.verif@gmail.com'): User
    {
        return User::create([
            'name' => 'Panitia Kompetisi',
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
            'status_akun' => 'aktif',
            'institution_name' => 'Himpunan Mahasiswa IT Del',
        ]);
    }

    private function createPeserta(string $email = 'siswa.verif@gmail.com'): User
    {
        return User::create([
            'name' => 'Dewi Lestari',
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'peserta',
            'status_akun' => 'aktif',
            'phone' => '081234567890',
            'nisn' => '0079988776',
            'gender' => 'Perempuan',
            'school_name' => 'SMA Unggul Del',
            'education_level' => 'SMA',
            'grade' => 'Kelas XI',
            'city' => 'Kabupaten Toba',
            'province' => 'Sumatera Utara',
        ]);
    }

    private function createCompetition(User $organizer): Competition
    {
        return Competition::create([
            'user_id' => $organizer->id,
            'slug' => 'del-science-2026',
            'title' => 'Del Science Olympiad 2026',
            'short_title' => 'DSO 2026',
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
            'is_published' => true,
            'registration_fee' => 50000,
            'fee_unit' => 'Peserta',
            'quota' => 200,
            'description' => 'Olimpiade sains tingkat nasional diselenggarakan oleh Himpunan Mahasiswa IT Del.',
            'branches' => ['Matematika', 'Fisika'],
        ]);
    }

    public function test_organizer_can_only_access_and_verify_participants_of_their_own_competitions(): void
    {
        $owner = $this->createOrganizer('owner@gmail.com');
        $otherOrganizer = $this->createOrganizer('other@gmail.com');
        $peserta = $this->createPeserta();
        $competition = $this->createCompetition($owner);

        $registration = CompetitionRegistration::create([
            'user_id' => $peserta->id,
            'competition_id' => $competition->id,
            'registration_number' => 'DEL-DSO-2026-0001',
            'branch' => 'Matematika',
            'status' => 'menunggu_verifikasi',
        ]);

        // Guest redirected to login
        $this->get(route('penyelenggara.participants.index'))->assertRedirect(route('login'));

        // Peserta rejected with 403
        $this->actingAs($peserta)->get(route('penyelenggara.participants.index'))->assertForbidden();

        // Other organizer cannot view or verify someone else's competition participant
        $this->actingAs($otherOrganizer)->get(route('penyelenggara.participants.show', $registration))->assertForbidden();
        $this->actingAs($otherOrganizer)->post(route('penyelenggara.participants.approve', $registration))->assertForbidden();

        // Owner organizer can view list and detail
        $this->actingAs($owner)
            ->get(route('penyelenggara.participants.index'))
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertSee('DEL-DSO-2026-0001');

        $this->actingAs($owner)
            ->get(route('penyelenggara.participants.show', $registration))
            ->assertOk()
            ->assertSee('SMA Unggul Del');
    }

    public function test_organizer_verification_decisions_sync_with_participant_dashboard(): void
    {
        Storage::fake('public');

        $organizer = $this->createOrganizer();
        $peserta = $this->createPeserta();
        $competition = $this->createCompetition($organizer);

        $paymentPath = Storage::disk('public')->putFile(
            'registrations/user-'.$peserta->id,
            UploadedFile::fake()->create('bukti-transfer.pdf', 100, 'application/pdf')
        );
        $cardPath = Storage::disk('public')->putFile(
            'registrations/user-'.$peserta->id,
            UploadedFile::fake()->create('kartu-pelajar.pdf', 100, 'application/pdf')
        );

        $registration = CompetitionRegistration::create([
            'user_id' => $peserta->id,
            'competition_id' => $competition->id,
            'registration_number' => 'DEL-DSO-2026-0002',
            'branch' => 'Fisika',
            'status' => 'menunggu_verifikasi',
            'payment_proof_path' => $paymentPath,
            'student_card_path' => $cardPath,
            'payment_submitted_at' => now(),
        ]);

        // Penyelenggara bisa melihat berkas peserta secara langsung
        $this->actingAs($organizer)
            ->get(route('penyelenggara.participants.document', [$registration, 'payment_proof']))
            ->assertOk();

        // Tolak sementara untuk perbaikan wajib isi alasan
        $this->actingAs($organizer)
            ->post(route('penyelenggara.participants.revise', $registration), [
                'revision_reason' => '',
            ])
            ->assertSessionHasErrors('revision_reason');

        // 1. Penyelenggara minta perbaikan berkas dengan alasan tertentu
        $revisionReason = 'Bukti transfer belum mencantumkan tanggal transaksi. Mohon unggah ulang resi yang jelas.';
        $this->actingAs($organizer)
            ->post(route('penyelenggara.participants.revise', $registration), [
                'revision_reason' => $revisionReason,
            ])
            ->assertRedirect(route('penyelenggara.participants.show', $registration));

        $registration->refresh();
        $this->assertSame('revisi', $registration->status);
        $this->assertSame($revisionReason, $registration->admin_notes);
        $this->assertNull($registration->verified_at);

        // Peserta melihat status revisi, alasan perbaikan, dan notifikasi di dashboard peserta
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $peserta->id,
            'type' => ParticipantVerificationNotification::class,
        ]);

        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('Berkas Perlu Perbaikan')
            ->assertSee($revisionReason);

        $this->actingAs($peserta)
            ->get(route('peserta.registrations.index'))
            ->assertOk()
            ->assertSee('Perlu Revisi Berkas')
            ->assertSee('Unggah Ulang Berkas Perbaikan')
            ->assertSee($revisionReason);

        // 2. Penyelenggara menolak pendaftaran (validasi alasan wajib + sinkron ke peserta)
        $this->actingAs($organizer)
            ->post(route('penyelenggara.participants.reject', $registration), [
                'rejection_reason' => '',
            ])
            ->assertSessionHasErrors('rejection_reason');

        $rejectionReason = 'Peserta tidak memenuhi ketentuan jenjang yang dipersyaratkan panitia.';
        $this->actingAs($organizer)
            ->post(route('penyelenggara.participants.reject', $registration), [
                'rejection_reason' => $rejectionReason,
            ])
            ->assertRedirect(route('penyelenggara.participants.show', $registration));

        $registration->refresh();
        $this->assertSame('ditolak', $registration->status);
        $this->assertSame($rejectionReason, $registration->admin_notes);

        $this->actingAs($peserta)
            ->get(route('peserta.competitions.show', $competition))
            ->assertOk()
            ->assertSee('Pendaftaran Anda Ditolak Penyelenggara')
            ->assertSee($rejectionReason);

        // 3. Penyelenggara menerima & memverifikasi peserta -> Kartu Peserta terbuka di dashboard peserta
        $this->actingAs($organizer)
            ->post(route('penyelenggara.participants.approve', $registration), [
                'admin_notes' => 'Berkas sudah lengkap dan pembayaran terkonfirmasi.',
            ])
            ->assertRedirect(route('penyelenggara.participants.show', $registration));

        $registration->refresh();
        $this->assertSame('terverifikasi', $registration->status);
        $this->assertNotNull($registration->verified_at);
        $this->assertSame('Berkas sudah lengkap dan pembayaran terkonfirmasi.', $registration->admin_notes);

        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('1 Terverifikasi')
            ->assertSee('Pendaftaran &amp; Berkas Diterima', false);

        $this->actingAs($peserta)
            ->get(route('peserta.registrations.card', $registration))
            ->assertOk()
            ->assertSee('DEL-DSO-2026-0002')
            ->assertSee('TERVERIFIKASI');

        // Peserta bisa menandai semua notifikasi sudah dibaca
        $this->actingAs($peserta)
            ->post(route('peserta.notifications.read'))
            ->assertRedirect();

        $this->assertSame(0, $peserta->fresh()->unreadNotifications()->count());
    }

    public function test_login_page_displays_demo_accounts_for_both_peserta_and_penyelenggara(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Akun Uji Coba Peserta')
            ->assertSee('peserta@delolympic.id')
            ->assertSee('Akun Uji Coba Penyelenggara')
            ->assertSee('panitia@delolympic.id');
    }
}
