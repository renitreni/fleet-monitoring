<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DocumentExpiringNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Document $document,
        public string $status,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $expired = $this->status === 'expired';
        $vehicle = "{$this->document->car->year} {$this->document->car->make} {$this->document->car->model}";

        $message = (new MailMessage)
            ->subject(
                $expired
                    ? "Document expired: {$this->document->title}"
                    : "Document expiring soon: {$this->document->title}"
            )
            ->greeting("Hello {$notifiable->name},")
            ->line("Document: {$this->document->title}")
            ->line("Vehicle: {$vehicle}");

        if ($expired) {
            $message->line("This document expired on {$this->document->expires_at->format('M j, Y')}.");
        } else {
            $message->line("This document expires on {$this->document->expires_at->format('M j, Y')}.");
        }

        return $message->action('View Car', route('cars.show', $this->document->car));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'status' => $this->status,
            'document_id' => $this->document->id,
            'car_id' => $this->document->car_id,
            'title' => $this->document->title,
            'expires_at' => $this->document->expires_at->toIso8601String(),
        ];
    }
}
