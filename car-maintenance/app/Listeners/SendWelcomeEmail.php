<?php

namespace App\Listeners;

use App\Models\User;
use App\Notifications\EngagementNotification;
use App\Services\LifecycleEmails;
use Illuminate\Auth\Events\Registered;
use Throwable;

class SendWelcomeEmail
{
    public function __construct(protected LifecycleEmails $emails) {}

    public function handle(Registered $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        // A mail failure must never break sign-up.
        try {
            $this->emails->send($event->user, EngagementNotification::WELCOME);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
