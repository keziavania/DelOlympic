<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\VerifyEmailIndonesian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class RegistrationAndGoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_step_one_rejects_disposable_and_placeholder_emails(): void
    {
        $response = $this->post(route('register.step1'), [
            'role'                  => 'peserta',
            'name'                  => 'Siswa Uji Coba',
            'email'                 => 'asal@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'terms'                 => '1',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_manual_two_step_registration_sends_verification_and_blocks_dashboard_until_verified(): void
    {
        Notification::fake();

        // Langkah 1: Buat Akun
        $step1 = $this->post(route('register.step1'), [
            'role'                  => 'peserta',
            'name'                  => 'Siti Aisyah',
            'email'                 => 'siti.aisyah@gmail.com',
            'password'              => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'terms'                 => '1',
        ]);

        $step1->assertRedirect(route('register.biodata'));

        // Langkah 2: Lengkapi Biodata
        $step2 = $this->post(route('register.complete'), [
            'school_name'     => 'SMAN 1 Balige',
            'education_level' => 'SMA',
            'grade'           => 'Kelas XI',
            'gender'          => 'Perempuan',
            'city'            => 'Kab. Toba',
            'nisn'            => '0071112233',
            'phone'           => '081234567890',
        ]);

        $step2->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'siti.aisyah@gmail.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmailIndonesian::class);

        // Belum verifikasi -> tidak bisa masuk dashboard peserta
        $this->actingAs($user)
            ->get(route('peserta.dashboard'))
            ->assertRedirect(route('verification.notice'));

        // Klik link verifikasi email
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $this->actingAs($user)
            ->get($verificationUrl)
            ->assertRedirect(route('peserta.dashboard'));

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_google_signup_skips_step_one_and_auto_verifies_email(): void
    {
        config([
            'services.google.client_id'     => 'real-client-id',
            'services.google.client_secret' => 'real-client-secret',
        ]);

        $googleUser = Mockery::mock(SocialiteUser::class);
        $googleUser->shouldReceive('getId')->andReturn('google-uid-12345');
        $googleUser->shouldReceive('getName')->andReturn('Andi Pratama');
        $googleUser->shouldReceive('getEmail')->andReturn('andi.pratama@gmail.com');
        $googleUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/avatar.jpg');

        $driver = Mockery::mock();
        $driver->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($driver);

        // Callback Google langsung mengarahkan ke Langkah 2 (Biodata)
        $callback = $this->withSession(['google_auth_role' => 'peserta'])
            ->get(route('auth.google.callback'));

        $callback->assertRedirect(route('register.biodata'));

        // Lihat halaman Langkah 2 menampilkan status email terverifikasi
        $this->get(route('register.biodata'))
            ->assertOk()
            ->assertSee('andi.pratama@gmail.com')
            ->assertSee('Email terverifikasi');

        // Submit Langkah 2 -> langsung masuk dashboard peserta tanpa perlu verifikasi email ulang
        $complete = $this->post(route('register.complete'), [
            'school_name'     => 'SMA Unggul Del',
            'education_level' => 'SMA',
            'grade'           => 'Kelas X',
            'gender'          => 'Laki-laki',
            'city'            => 'Kab. Toba',
            'phone'           => '081298765432',
        ]);

        $complete->assertRedirect(route('peserta.dashboard'));

        $user = User::where('email', 'andi.pratama@gmail.com')->firstOrFail();
        $this->assertSame('google-uid-12345', $user->google_id);
        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_redirect_handles_unconfigured_credentials_gracefully(): void
    {
        config([
            'services.google.client_id'     => 'your-google-client-id',
            'services.google.client_secret' => 'your-google-client-secret',
        ]);

        $response = $this->get(route('auth.google.redirect', ['role' => 'peserta', 'intent' => 'register']));

        $response->assertRedirect(route('register', ['role' => 'peserta']));
        $response->assertSessionHas('error');
    }
}
