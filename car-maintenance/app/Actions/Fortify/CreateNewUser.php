<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\ReferralService;
use App\Services\UserNameChanges;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function __construct(private UserNameChanges $nameChanges, private ReferralService $referrals) {}

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255', $this->nameChanges->uniqueRule()],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'country' => ['required', 'string', 'size:2'],
            'password' => $this->passwordRules(),
        ])->validate();

        $referrer = $this->referrals->referrerFor(session('referral_code'), $input['email']);
        session()->forget('referral_code');

        return User::create([
            'name' => $this->nameChanges->displayName($input['name']),
            'normalized_name' => $this->nameChanges->normalizedName($input['name']),
            'email' => $input['email'],
            'country' => $input['country'],
            'password' => Hash::make($input['password']),
            'email_verified_at' => now(),
            'referred_by_id' => $referrer?->id,
        ]);
    }
}
