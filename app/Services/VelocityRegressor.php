<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Target;
use App\Models\SalesmanTask;
use App\Models\TaskProgress;

class VelocityRegressor
{
    /**
     * Fit a linear regression line: y = m * x + c
     *
     * @param array $x independent variables (days, etc.)
     * @param array $y dependent variables (completion percentages)
     * @return array ['slope' => float, 'intercept' => float]
     */
    public static function fit(array $x, array $y): array
    {
        $n = count($x);
        if ($n === 0 || count($y) !== $n) {
            return ['slope' => 0, 'intercept' => 0];
        }

        $sumX = array_sum($x);
        $sumY = array_sum($y);
        $sumXY = 0;
        $sumXX = 0;

        for ($i = 0; $i < $n; $i++) {
            $sumXY += $x[$i] * $y[$i];
            $sumXX += $x[$i] * $x[$i];
        }

        $denominator = ($n * $sumXX) - ($sumX * $sumX);
        if ($denominator == 0) {
            // Underdetermined or perfectly vertical line, return flat line or average
            return ['slope' => 0, 'intercept' => $n > 0 ? $sumY / $n : 0];
        }

        $slope = (($n * $sumXY) - ($sumX * $sumY)) / $denominator;
        $intercept = ($sumY - ($slope * $sumX)) / $n;

        return [
            'slope' => $slope,
            'intercept' => $intercept
        ];
    }

    /**
     * Analyze completion velocity for an employee's target and predict percentage at expiration.
     *
     * @param Target $target
     * @return array [
     *   'is_on_track_to_miss' => bool,
     *   'predicted_percentage' => float,
     *   'daily_slope' => float,
     *   'weekly_slope' => float,
     *   'monthly_slope' => float
     * ]
     */
    public function predict(Target $target): array
    {
        $employeeId = $target->employee_id;
        $startDate = Carbon::parse($target->start_date);
        $endDate = Carbon::parse($target->end_date);
        $today = Carbon::now();

        $totalDays = max(1, $startDate->diffInDays($endDate));
        $daysElapsed = max(0, $startDate->diffInDays($today));

        // Gather all approved progress records for this user that fall within the target period
        $progressRecords = TaskProgress::where('user_id', $employeeId)
            ->where('approval_status', 'approved')
            ->whereBetween('created_at', [$startDate->startOfDay(), $today->endOfDay()])
            ->orderBy('created_at', 'asc')
            ->get();

        // 1. Daily Scale
        $dailyPoints = $this->getCompletionPoints($progressRecords, $startDate, $today, 'day');
        $dailyFit = self::fit($dailyPoints['x'], $dailyPoints['y']);
        $dailyPrediction = $dailyFit['slope'] * $totalDays + $dailyFit['intercept'];

        // 2. Weekly Scale
        $weeklyPoints = $this->getCompletionPoints($progressRecords, $startDate, $today, 'week');
        $weeklyFit = self::fit($weeklyPoints['x'], $weeklyPoints['y']);
        // Since x is in weeks (7-day intervals), expiration is at $totalDays / 7
        $weeklyPrediction = $weeklyFit['slope'] * ($totalDays / 7) + $weeklyFit['intercept'];

        // 3. Monthly Scale
        $monthlyPoints = $this->getCompletionPoints($progressRecords, $startDate, $today, 'month');
        $monthlyFit = self::fit($monthlyPoints['x'], $monthlyPoints['y']);
        // Since x is in months (30-day intervals), expiration is at $totalDays / 30
        $monthlyPrediction = $monthlyFit['slope'] * ($totalDays / 30) + $monthlyFit['intercept'];

        // Average helper predictions
        // If there are no data points, default back to using current target percentage velocity
        if (empty($dailyPoints['x'])) {
            $currentPct = floatval($target->percentage);
            // If they are making progress, project current rate
            $velocity = $daysElapsed > 0 ? $currentPct / $daysElapsed : 0;
            $predictedPercentage = $velocity * $totalDays;
        } else {
            // Blend predictions or use the daily prediction as key, but weighted by weekly and monthly
            $predictions = [];
            if (!empty($dailyPoints['x'])) $predictions[] = $dailyPrediction;
            if (!empty($weeklyPoints['x'])) $predictions[] = $weeklyPrediction;
            if (!empty($monthlyPoints['x'])) $predictions[] = $monthlyPrediction;

            $predictedPercentage = array_sum($predictions) / count($predictions);
        }

        // Cap prediction between 0% and 120%
        $predictedPercentage = max(0, min(120, $predictedPercentage));

        // If the predicted percentage is less than 100% (target not fully completed), they are on track to miss it
        $isOnTrackToMiss = $predictedPercentage < 100.00;

        return [
            'is_on_track_to_miss' => $isOnTrackToMiss,
            'predicted_percentage' => round($predictedPercentage, 2),
            'daily_slope' => round($dailyFit['slope'], 4),
            'weekly_slope' => round($weeklyFit['slope'], 4),
            'monthly_slope' => round($monthlyFit['slope'], 4),
        ];
    }

    /**
     * Map progress records to time intervals
     */
    private function getCompletionPoints($progressRecords, Carbon $startDate, Carbon $today, string $unit): array
    {
        $x = [];
        $y = [];

        if ($progressRecords->isEmpty()) {
            return ['x' => $x, 'y' => $y];
        }

        $daysCount = (int) $startDate->diffInDays($today);

        // Map progress records by day
        $dailyProgress = [];
        foreach ($progressRecords as $record) {
            $dayIndex = min($daysCount, $startDate->diffInDays(Carbon::parse($record->created_at)));
            // Accumulate/average out percentages for tasks completed
            // For a task progress, it has percentage or count of completed items
            $totalSubtasks = 1;
            $completedSubtasks = 0;
            
            if ($record->task) {
                $totalSubtasks = count($record->task->tasks ?? []);
            }
            if ($record->task_completion) {
                $completedSubtasks = count(array_filter($record->task_completion));
            }
            
            $pct = $totalSubtasks > 0 ? ($completedSubtasks / $totalSubtasks) * 100 : 0;
            $dailyProgress[$dayIndex][] = $pct;
        }

        // Calculate average percentage per day index
        $cumulativeProgress = 0;
        $activeAverages = [];

        for ($i = 0; $i <= $daysCount; $i++) {
            if (isset($dailyProgress[$i])) {
                $activeAverages[$i] = array_sum($dailyProgress[$i]) / count($dailyProgress[$i]);
            } else {
                // If no updates on this day, fallback to last known progress
                $activeAverages[$i] = $i > 0 ? $activeAverages[$i - 1] : 0;
            }
        }

        // Aggregate points based on unit
        if ($unit === 'day') {
            for ($i = 0; $i <= $daysCount; $i++) {
                $x[] = $i;
                $y[] = $activeAverages[$i];
            }
        } elseif ($unit === 'week') {
            $weeksCount = ceil($daysCount / 7);
            for ($w = 0; $w < $weeksCount; $w++) {
                $x[] = $w;
                // Average of the week
                $weekPct = [];
                for ($d = $w * 7; $d < min($daysCount + 1, ($w + 1) * 7); $d++) {
                    $weekPct[] = $activeAverages[$d];
                }
                $y[] = count($weekPct) > 0 ? array_sum($weekPct) / count($weekPct) : 0;
            }
        } elseif ($unit === 'month') {
            $monthsCount = ceil($daysCount / 30);
            for ($m = 0; $m < $monthsCount; $m++) {
                $x[] = $m;
                // Average of the month
                $monthPct = [];
                for ($d = $m * 30; $d < min($daysCount + 1, ($m + 1) * 30); $d++) {
                    $monthPct[] = $activeAverages[$d];
                }
                $y[] = count($monthPct) > 0 ? array_sum($monthPct) / count($monthPct) : 0;
            }
        }

        return ['x' => $x, 'y' => $y];
    }
}
