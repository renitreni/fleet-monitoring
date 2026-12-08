<?php

namespace App\Services;

use App\Models\User;

class PlanFeatures
{
    public function unlimitedCars(User $user): bool
    {
        return $user->isPremium();
    }

    public function costAnalytics(User $user): bool
    {
        return $user->isPremium();
    }

    public function documentStorage(User $user): bool
    {
        return $user->isPremium();
    }

    public function smsReminders(User $user): bool
    {
        return $user->isPremium();
    }

    public function aiSuggestions(User $user): bool
    {
        return $user->isPremium();
    }

    /**
     * Premium bundle with the current user's unlock state, for display.
     *
     * @return array<int, array{key: string, label: string, description: string, unlocked: bool}>
     */
    public function forUser(User $user): array
    {
        return [
            [
                'key' => 'unlimited_cars',
                'label' => 'Unlimited cars',
                'description' => 'Add as many vehicles as you own — no weekly cap, no referral grind.',
                'unlocked' => $this->unlimitedCars($user),
            ],
            [
                'key' => 'cost_analytics',
                'label' => 'Cost analytics',
                'description' => 'Cost per km, monthly spend charts, and yearly breakdowns for every car.',
                'unlocked' => $this->costAnalytics($user),
            ],
            [
                'key' => 'document_storage',
                'label' => 'Document vault',
                'description' => 'Store receipts, registration, insurance, and inspection documents with expiry reminders.',
                'unlocked' => $this->documentStorage($user),
            ],
            [
                'key' => 'sms_reminders',
                'label' => 'SMS reminders',
                'description' => 'Get oil-change and maintenance reminders by text message.',
                'unlocked' => $this->smsReminders($user),
            ],
            [
                'key' => 'ai_suggestions',
                'label' => 'AI oil suggestions',
                'description' => 'Generate AI-powered oil and service-interval recommendations for any vehicle.',
                'unlocked' => $this->aiSuggestions($user),
            ],
        ];
    }
}
