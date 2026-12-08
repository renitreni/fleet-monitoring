<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;

class PremiumTrialGrantedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $days,
        public Carbon $trialEndsAt,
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
        return (new MailMessage)
            ->subject("You've earned {$this->days} days of Motologic Premium")
            ->greeting("Hello {$notifiable->name},")
            ->line("Thanks for referring friends to Motologic! Your {$this->days}-day premium trial is now active.")
            ->line('Premium unlocks unlimited cars, cost analytics, the document vault, SMS reminders, and AI oil suggestions.')
            ->line("Your trial runs until {$this->trialEndsAt->format('M j, Y')}.")
            ->action('Explore Premium', route('premium.show'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'days' => $this->days,
            'trial_ends_at' => $this->trialEndsAt->toIso8601String(),
        ];
    }
}
