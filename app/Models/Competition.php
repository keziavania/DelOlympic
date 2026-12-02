<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'slug',
    'title',
    'short_title',
    'subtitle',
    'organizer',
    'category',
    'category_label',
    'participation_type',
    'min_team_members',
    'max_team_members',
    'education_levels',
    'education_label',
    'status',
    'approval_status',
    'is_published',
    'revision_notes',
    'reviewed_by',
    'reviewed_at',
    'registration_fee',
    'fee_unit',
    'quota',
    'registration_start',
    'registration_end',
    'technical_meeting_date',
    'event_date',
    'final_date',
    'total_prize_summary',
    'description',
    'prizes',
    'syllabus',
    'requirements',
    'timeline',
    'branches',
    'theme_image',
    'accent_color',
    'icon_symbol',
    'guidebook_url',
    'juknis_path',
    'group_link',
    'contact_person',
    'exam_link',
    'venue_name',
    'venue_address',
    'maps_query',
])]
class Competition extends Model
{
    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'education_levels' => 'array',
            'prizes' => 'array',
            'syllabus' => 'array',
            'requirements' => 'array',
            'timeline' => 'array',
            'branches' => 'array',
            'registration_start' => 'date',
            'registration_end' => 'date',
            'technical_meeting_date' => 'date',
            'event_date' => 'date',
            'final_date' => 'date',
            'is_published' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Penyelenggara yang mengajukan lomba ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Admin yang meninjau pengajuan lomba ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Pendaftaran peserta untuk kompetisi ini.
     *
     * @return HasMany<CompetitionRegistration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(CompetitionRegistration::class);
    }

    /**
     * Pengumuman khusus kompetisi ini.
     *
     * @return HasMany<Announcement, $this>
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    /**
     * Cek apakah kompetisi cocok dengan jenjang pendidikan peserta.
     */
    public function supportsEducationLevel(?string $educationLevel): bool
    {
        if (empty($educationLevel)) {
            return true;
        }

        $levels = $this->education_levels ?? [];

        return in_array($educationLevel, $levels, true);
    }

    /**
     * Cek apakah lomba bertipe tim.
     */
    public function isTeamCompetition(): bool
    {
        return $this->participation_type === 'tim';
    }

    /**
     * Cek apakah pendaftaran sedang dibuka.
     */
    public function isRegistrationOpen(): bool
    {
        return $this->status === 'buka';
    }

    /**
     * Format biaya registrasi dalam Rupiah.
     */
    public function formattedFee(): string
    {
        if ($this->registration_fee === 0) {
            return 'Gratis';
        }

        return 'Rp '.number_format($this->registration_fee, 0, ',', '.').' / '.$this->fee_unit;
    }

    /**
     * Label status pendaftaran berbahasa Indonesia.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'buka' => 'Pendaftaran Dibuka',
            'segera' => 'Segera Dibuka',
            'tutup' => 'Ditutup',
            default => ucfirst($this->status),
        };
    }

    /**
     * Label status persetujuan admin berbahasa Indonesia.
     */
    public function approvalStatusLabel(): string
    {
        return match ($this->approval_status) {
            'menunggu' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            default => ucfirst((string) $this->approval_status),
        };
    }

    /**
     * Nama lokasi / gedung pelaksanaan ujian di Kampus IT Del.
     */
    public function resolvedVenueName(): string
    {
        return $this->venue_name ?: 'Kampus Institut Teknologi Del (IT Del)';
    }

    /**
     * Alamat lengkap lokasi ujian.
     */
    public function resolvedVenueAddress(): string
    {
        return $this->venue_address ?: 'Jl. Sisingamangaraja, Sitoluama, Kec. Laguboti, Kab. Toba, Sumatera Utara 22381';
    }

    /**
     * Query pencarian lokasi untuk Google Maps.
     */
    public function resolvedMapsQuery(): string
    {
        return $this->maps_query ?: 'Institut Teknologi Del, Sitoluama, Laguboti, Toba, Sumatera Utara';
    }

    /**
     * URL iframe Google Maps Embed interaktif tanpa memerlukan API key berbayar.
     */
    public function googleMapsEmbedUrl(): string
    {
        return 'https://maps.google.com/maps?q='.rawurlencode($this->resolvedMapsQuery()).'&t=&z=16&ie=UTF8&iwloc=&output=embed';
    }

    /**
     * URL Google Maps Directions untuk membuka navigasi rute dari posisi peserta ke IT Del.
     */
    public function googleMapsDirectionsUrl(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($this->resolvedMapsQuery());
    }
}
