<?php

return [
    'free_weekly_car_limit' => (int) env('FREE_WEEKLY_CAR_LIMIT', 3),
    'referral_bonus_car_slots' => (int) env('REFERRAL_BONUS_CAR_SLOTS', 1),
    'referrals_per_premium_trial' => (int) env('REFERRALS_PER_PREMIUM_TRIAL', 3),
    'referral_premium_trial_days' => (int) env('REFERRAL_PREMIUM_TRIAL_DAYS', 30),
];
