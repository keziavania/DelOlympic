<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminDecisionNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $category,
        private readonly string $status,
        private readonly string $title,
        private readonly string $message,
        private readonly ?string $reason = null,
        private readonly ?string $targetSlug = null,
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
            'category' => $this->category,
            'status' => $this->status,
            'title' => $this->title,
            'message' => $this->message,
            'reason' => $this->reason,
            'target_slug' => $this->targetSlug,
        ];
    }
}
