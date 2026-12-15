<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use Illuminate\Support\Collection;

class PeriodContext
{
    public static function current(): ?AcademicPeriod
    {
        $sessionId = session('active_period_id');

        if ($sessionId) {
            $period = AcademicPeriod::find($sessionId);
            if ($period) {
                return $period;
            }
        }

        $active = AcademicPeriod::where('is_active', true)->first()
            ?? AcademicPeriod::orderByDesc('start_date')->first();

        if ($active) {
            session(['active_period_id' => $active->id]);
        }

        return $active;
    }

    public static function all(): Collection
    {
        return AcademicPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();
    }

    public static function set(int $periodId): void
    {
        if (AcademicPeriod::whereKey($periodId)->exists()) {
            session(['active_period_id' => $periodId]);
        }
    }
}
