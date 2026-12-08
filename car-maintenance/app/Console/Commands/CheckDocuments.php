<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\NotificationLog;
use App\Models\User;
use App\Notifications\DocumentExpiringNotification;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('documents:check')]
#[Description('Notify owners of documents that are expired or expiring within the next 30 days.')]
class CheckDocuments extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $sent = 0;

        Document::with(['user', 'car'])
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays(30))
            ->each(function (Document $document) use (&$sent): void {
                $status = $document->expires_at->lt(today()) ? 'expired' : 'expiring';
                $type = "document_{$status}";

                $alreadySent = NotificationLog::where('notifiable_id', $document->user_id)
                    ->where('notifiable_type', User::class)
                    ->where('notification_type', $type)
                    ->where('data->document_id', $document->id)
                    ->whereDate('sent_at', today())
                    ->exists();

                if ($alreadySent) {
                    return;
                }

                $document->user->notify(new DocumentExpiringNotification($document, $status));

                NotificationLog::create([
                    'notifiable_id' => $document->user_id,
                    'notifiable_type' => User::class,
                    'notification_type' => $type,
                    'data' => [
                        'document_id' => $document->id,
                        'car_id' => $document->car_id,
                        'title' => $document->title,
                    ],
                    'sent_at' => now(),
                ]);

                $sent++;
            });

        $this->info("{$sent} document notification(s) sent.");

        return self::SUCCESS;
    }
}
