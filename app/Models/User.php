<?php

namespace App\Models;

use App\Notifications\ResetPasswordIndonesian;
use App\Notifications\VerifyEmailIndonesian;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'email_verified_at',
    'google_id',
    'google_avatar',
    'password',
    'role',
    'status_akun',
    'rejection_reason',
    'verified_by',
    'verified_at',
    'phone',
    'nisn',
    'gender',
    'school_name',
    'education_level',
    'grade',
    'province',
    'city',
    'institution_name',
    'institution_type',
    'position',
    'institution_address',
    'institution_website',
    'institution_phone',
    'document_link',
    'legal_document_path',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Kirim notifikasi verifikasi email berbahasa Indonesia.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailIndonesian);
    }

    /**
     * Kirim notifikasi atur ulang kata sandi berbahasa Indonesia.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordIndonesian($token));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPenyelenggara(): bool
    {
        return $this->role === 'penyelenggara';
    }

    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }

    /**
     * Daftar registrasi lomba yang diikuti peserta.
     *
     * @return HasMany<CompetitionRegistration, $this>
     */
    public function competitionRegistrations(): HasMany
    {
        return $this->hasMany(CompetitionRegistration::class);
    }

    /**
     * Daftar pengajuan/event lomba yang dimiliki penyelenggara.
     *
     * @return HasMany<Competition, $this>
     */
    public function competitions(): HasMany
    {
        return $this->hasMany(Competition::class, 'user_id');
    }

    /**
     * Admin yang memverifikasi akun ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Cek apakah biodata inti peserta sudah lengkap untuk kartu peserta & sertifikat.
     */
    public function isParticipantProfileComplete(): bool
    {
        return ! empty($this->name)
            && ! empty($this->phone)
            && ! empty($this->nisn)
            && ! empty($this->school_name)
            && ! empty($this->education_level)
            && ! empty($this->grade);
    }
}