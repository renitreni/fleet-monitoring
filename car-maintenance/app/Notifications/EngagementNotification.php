<?php

namespace App\Notifications;

use App\Models\Car;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EngagementNotification extends Notification
{
    use Queueable;

    public const WELCOME = 'welcome';

    public const SETUP_REMINDER = 'setup_reminder';

    public const INACTIVITY_NUDGE = 'inactivity_nudge';

    public const MILEAGE_UPDATE_NUDGE = 'mileage_update_nudge';

    public const NO_OIL_CHANGE_REMINDER = 'no_oil_change_reminder';

    public function __construct(
        public string $type,
        public ?Car $car = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $carName = $this->car ? "{$this->car->year} {$this->car->make} {$this->car->model}" : null;

        $mail = (new MailMessage)->greeting("Hello {$notifiable->name},");

        return match ($this->type) {
            self::WELCOME => $mail
                ->subject('Welcome to Motologic')
                ->line('Thanks for joining Motologic. Add your car to start tracking oil changes and get reminders before they are due.')
                ->action('Add your car', route('cars.create')),
            self::SETUP_REMINDER => $mail
                ->subject('Finish setting up your car')
                ->line('You are almost there. Add your car and log its last oil change so we can remind you when the next one is due.')
                ->action('Continue setup', route('dashboard')),
            self::INACTIVITY_NUDGE => $mail
                ->subject('Your garage misses you')
                ->line("It has been a while since your last visit. Check your cars' maintenance status and keep them road-ready.")
                ->action('Open dashboard', route('dashboard')),
            self::MILEAGE_UPDATE_NUDGE => $mail
                ->subject("Update the mileage on your {$carName}")
                ->line("Keep your oil change reminders accurate by updating the odometer reading of your {$carName}.")
                ->action('Update mileage', route('cars.show', $this->car)),
            self::NO_OIL_CHANGE_REMINDER => $mail
                ->subject("Log the last oil change for your {$carName}")
                ->line("We can't remind you about oil changes for your {$carName} until you log the last one.")
                ->action('Log oil change', route('cars.show', $this->car)),
        };
    }

    /**
     * Short text shown in the in-app notification list.
     */
    public function message(): string
    {
        $carName = $this->car ? "{$this->car->make} {$this->car->model}" : null;

        return match ($this->type) {
            self::WELCOME => 'Welcome to Motologic! Add your first car to get started.',
            self::SETUP_REMINDER => 'Finish setting up your car to get oil change reminders.',
            self::INACTIVITY_NUDGE => 'Check in on your garage and keep your cars road-ready.',
            self::MILEAGE_UPDATE_NUDGE => "Time to update the mileage of your {$carName}.",
            self::NO_OIL_CHANGE_REMINDER => "Log the last oil change for your {$carName}.",
        };
    }
}
