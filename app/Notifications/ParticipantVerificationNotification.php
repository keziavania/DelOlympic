<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ParticipantVerificationNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $status,
        private readonly string $title,
        private readonly string $message,
        private readonly int $registrationId,
        private readonly string $registrationNumber,
        private readonly string $competitionSlug,
        private readonly string $competitionTitle,
        private readonly ?string $reason = null,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'registration',
            'status' => $this->status,
            'title' => $this->title,
            'message' => $this->message,
            'reason' => $this->reason,
            'registration_id' => $this->registrationId,
            'registration_number' => $this->registrationNumber,
            'competition_slug' => $this->competitionSlug,
            'competition_title' => $this->competitionTitle,
        ];
    }
}
