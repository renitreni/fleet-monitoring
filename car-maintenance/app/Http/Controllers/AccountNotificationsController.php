<?php

namespace App\Http\Controllers;

use App\Services\PlanFeatures;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountNotificationsController extends Controller
{
    /**
     * Update the user's phone number and SMS reminder preference.
     */
    public function update(Request $request, PlanFeatures $planFeatures): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => [
                'nullable',
                Rule::requiredIf($request->boolean('sms_reminders')),
                'string',
                'max:30',
                'regex:/^\+?[0-9][0-9 ().-]*$/',
            ],
            'sms_reminders' => ['boolean'],
        ]);

        $smsReminders = (bool) ($validated['sms_reminders'] ?? false);

        if ($smsReminders && ! $planFeatures->smsReminders($request->user())) {
            return back()->with('error', 'SMS reminders are a Premium feature.');
        }

        $request->user()->forceFill([
            'phone' => $validated['phone'] ?? null,
            'sms_reminders' => $smsReminders,
        ])->save();

        return back()->with('success', 'Notification preferences saved.');
    }
}
