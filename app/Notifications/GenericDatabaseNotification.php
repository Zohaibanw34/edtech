<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class GenericDatabaseNotification extends Notification
{
    public function __construct(
        public string $title,
        public string $body,
        public string $category = 'system',
        public array $meta = []
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'category' => $this->category,
            'meta' => $this->meta,
        ];
    }
}
