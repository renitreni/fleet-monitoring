<?php

namespace App\Http\Controllers;

use App\Services\PlanFeatures;
use App\Services\UserNameChanges;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Inertia\Response;

class AccountController extends Controller
{
    public function show(Request $request, UserNameChanges $nameChanges, PlanFeatures $planFeatures): Response
    {
        $token = $request->query('token');
        $validToken = is_string($token) && Password::broker(config('fortify.passwords'))->tokenExists($request->user(), $token);

        return inertia('Account/Show', [
            'passwordResetToken' => $validToken ? $token : null,
            'passwordStatus' => $token && ! $validToken
                ? 'This verification link is invalid or expired. Please request a new email.'
                : $request->session()->get('passwordStatus'),
            'nameChangeQuota' => $nameChanges->quota($request->user()),
            'smsPreferences' => [
                'phone' => $request->user()->phone,
                'sms_reminders' => (bool) $request->user()->sms_reminders,
                'can_use_sms' => $planFeatures->smsReminders($request->user()),
            ],
        ]);
    }
}
