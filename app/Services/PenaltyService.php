<?php

namespace App\Services;

use App\Models\Borrow;
use Carbon\Carbon;

class PenaltyService
{
    const LOAN_PERIOD_DAYS = 7;

    const PENALTY_PER_DAY = 150;

    /**
     * Calculate penalty details for a borrow record.
     *
     * @return array{due_date: \Carbon\Carbon, late_days: int, penalty: int}
     */
    public static function calculate(Borrow $borrow): array
    {
        $borrowDate = Carbon::parse($borrow->borrow_date);
        $dueDate = $borrowDate->copy()->addDays(self::LOAN_PERIOD_DAYS);
        $today = Carbon::now();

        if (
            in_array($borrow->status, ['approved', 'return_pending'])
            && $today->gt($dueDate)
        ) {
            $lateDays = (int) $dueDate->diffInDays($today);
            $penalty = $lateDays * self::PENALTY_PER_DAY;
        } else {
            $lateDays = 0;
            $penalty = 0;
        }

        return [
            'due_date' => $dueDate,
            'late_days' => $lateDays,
            'penalty' => $penalty,
        ];
    }
}
