<?php

namespace App\Services;

use App\Models\FuelLog;
use App\Models\MaintenanceRecord;
use App\Models\OilChange;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ActivityStreak
{
    /**
     * Count consecutive months with logged maintenance activity, ending at
     * the current or previous month. An idle current month does not break
     * the streak because the month is still in progress.
     */
    public function months(User $user): int
    {
        $activeMonths = $this->activeMonths($user);

        $cursor = now()->startOfMonth();
        if (! $activeMonths->contains($cursor->format('Y-m'))) {
            $cursor->subMonth();
        }

        $streak = 0;
        while ($activeMonths->contains($cursor->format('Y-m'))) {
            $streak++;
            $cursor->subMonth();
        }

        return $streak;
    }

    /**
     * @return Collection<int, string>
     */
    private function activeMonths(User $user)
    {
        $cars = fn ($query) => $query->where('user_id', $user->id);

        return OilChange::whereHas('car', $cars)->pluck('last_changed_at')
            ->merge(MaintenanceRecord::whereHas('car', $cars)->pluck('performed_at'))
            ->merge(FuelLog::whereHas('car', $cars)->pluck('filled_at'))
            ->map(fn ($date): string => Carbon::parse($date)->format('Y-m'))
            ->unique()
            ->values();
    }
}
