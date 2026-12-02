<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Competition;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman landing utama dengan katalog kompetisi dan pengumuman dinamis dari database.
     */
    public function index(): View
    {
        $competitions = Schema::hasTable('competitions')
            ? Competition::query()
                ->where('approval_status', 'disetujui')
                ->where('is_published', true)
                ->orderByRaw("CASE WHEN status = 'buka' THEN 0 WHEN status = 'segera' THEN 1 ELSE 2 END")
                ->orderBy('registration_end')
                ->latest()
                ->get()
            : collect();

        $categories = $competitions
            ->mapWithKeys(fn (Competition $comp): array => [$comp->category => $comp->category_label])
            ->filter()
            ->all();

        $announcements = Schema::hasTable('announcements')
            ? Announcement::with('competition')
                ->orderByDesc('is_pinned')
                ->orderByDesc('published_at')
                ->latest()
                ->take(6)
                ->get()
            : collect();

        $competitionModalData = $competitions->mapWithKeys(function (Competition $comp): array {
            $regStart = $comp->registration_start?->translatedFormat('d F Y');
            $regEnd = $comp->registration_end?->translatedFormat('d F Y');
            $regPeriod = ($regStart && $regEnd)
                ? "{$regStart} s.d. {$regEnd}"
                : ($regEnd ? "s.d. {$regEnd}" : 'Mengikuti jadwal resmi');

            $syllabusText = ! empty($comp->syllabus)
                ? implode(', ', $comp->syllabus)
                : (! empty($comp->branches) ? 'Cabang lomba: '.implode(', ', $comp->branches) : $comp->description);

            return [
                $comp->slug => [
                    'title' => "{$comp->short_title} - {$comp->title}",
                    'category' => $comp->category_label,
                    'organizer' => $comp->organizer,
                    'target' => $comp->education_label,
                    'registrationPeriod' => $regPeriod,
                    'eventDate' => $comp->event_date?->translatedFormat('d F Y') ?? 'Akan diumumkan',
                    'fee' => $comp->formattedFee(),
                    'prizes' => ! empty($comp->prizes)
                        ? $comp->prizes
                        : array_filter([$comp->total_prize_summary ?: 'Piagam & E-Sertifikat Resmi Del Olympic']),
                    'syllabus' => $syllabusText,
                    'description' => $comp->description,
                ],
            ];
        })->all();

        return view('welcome', compact(
            'competitions',
            'categories',
            'announcements',
            'competitionModalData'
        ));
    }
}
