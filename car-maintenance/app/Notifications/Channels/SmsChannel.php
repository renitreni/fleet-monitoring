<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SmsChannel
{
    /**
     * Send the given notification as an SMS via the configured webhook.
     *
     * Delivery is skipped silently when no webhook is configured or the
     * notifiable has no phone number.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        $webhookUrl = config('services.sms.webhook_url');

        if (! $webhookUrl || empty($notifiable->phone)) {
            return;
        }

        $message = $notification->toSms($notifiable);

        if ($message === null || $message === '') {
            return;
        }

        try {
            $response = Http::connectTimeout(3)
                ->timeout((int) config('services.sms.timeout', 10))
                ->post($webhookUrl, [
                    'to' => $notifiable->phone,
                    'message' => $message,
                ]);

            if (! $response->successful()) {
                Log::warning('SMS delivery failed', [
                    'user_id' => $notifiable->id ?? null,
                    'status' => $response->status(),
                ]);
            }
        } catch (Throwable $exception) {
            Log::warning('SMS delivery failed', [
                'user_id' => $notifiable->id ?? null,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
