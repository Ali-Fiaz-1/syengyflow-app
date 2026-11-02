<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LiquidityForecaster
{
    /**
     * Forecasts petty cash liquidity exhaustion date for a department.
     * Returns an array with projection stats and alert flag.
     *
     * @param string $department The department code (OES, OTT, AT, OT, OTR)
     * @return array
     */
    public function forecastDepartmentLiquidity(string $department): array
    {
        // 1. Get current balance: sum of remaining balance of all active employees
        $currentBalance = (float) Employee::where('department', $department)
            ->sum('remaining_balance');

        // 2. Fetch expenses from the last 30 days to compute daily burn rate
        $thirtyDaysAgo = Carbon::now()->subDays(30)->toDateString();
        $recentExpenses = Expense::where('division_code', $department)
            ->where('date', '>=', $thirtyDaysAgo)
            ->pluck('amount')
            ->map(fn($v) => (float) $v)
            ->toArray();

        $totalSpent = array_sum($recentExpenses);
        $dailyBurnRate = $totalSpent / 30.0;

        // Fallback to all history if no expenses in the last 30 days
        if ($dailyBurnRate <= 0.0) {
            $oldestExpense = Expense::where('division_code', $department)->orderBy('date', 'asc')->first();
            if ($oldestExpense) {
                $days = Carbon::parse($oldestExpense->date)->diffInDays(Carbon::now());
                $days = max(1, $days);
                $allTimeSpent = Expense::where('division_code', $department)->sum('amount');
                $dailyBurnRate = $allTimeSpent / $days;
            }
        }

        // Avoid division by zero
        if ($dailyBurnRate <= 0.0) {
            return [
                'current_balance' => $currentBalance,
                'daily_burn_rate' => 0.00,
                'days_remaining' => 9999,
                'projected_exhaustion_date' => null,
                'warn_this_month' => false,
                'status' => 'Stable'
            ];
        }

        $daysRemaining = $currentBalance / $dailyBurnRate;
        $projectedExhaustionDate = Carbon::now()->addDays(round($daysRemaining));

        // 3. Determine if the projection falls within the active calendar month
        $endOfMonth = Carbon::now()->endOfMonth();
        $daysLeftInMonth = Carbon::now()->diffInDays($endOfMonth);

        $warnThisMonth = $daysRemaining <= $daysLeftInMonth;
        
        $status = 'Safe';
        if ($warnThisMonth) {
            $status = $daysRemaining < 7 ? 'Critical' : 'Warning';
        }

        Log::info("LiquidityForecaster: Dept: {$department}. Balance: {$currentBalance}. BurnRate: {$dailyBurnRate}/day. DaysRemaining: {$daysRemaining}. Status: {$status}");

        return [
            'current_balance' => $currentBalance,
            'daily_burn_rate' => round($dailyBurnRate, 2),
            'days_remaining' => (int) round($daysRemaining),
            'projected_exhaustion_date' => $projectedExhaustionDate->toDateString(),
            'warn_this_month' => $warnThisMonth,
            'status' => $status
        ];
    }
}
