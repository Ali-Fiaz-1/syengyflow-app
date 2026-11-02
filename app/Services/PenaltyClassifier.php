<?php

namespace App\Services;

use App\Models\SalesmanTask;
use App\Models\TaskProgress;
use App\Models\User;
use Carbon\Carbon;

class PenaltyClassifier
{
    /**
     * Train a Naive Bayes classifier on historical tasks to identify critical categories
     * and calculate the penalty scaling factor for a specific employee.
     */
    public function getPenaltyScalingFactor(int $employeeId, SalesmanTask $task): float
    {
        // 1. Determine if the task's category is classified as "critical" based on historical failures
        $isCritical = $this->classifyTaskAsCritical($task);

        if (!$isCritical) {
            return 1.0; // No scaling for non-critical tasks
        }

        // 2. Calculate employee's performance history modifier
        // Get all tasks assigned to the employee in the past
        $allUserTasks = SalesmanTask::where(function ($query) use ($employeeId) {
                $query->whereJsonContains('assigned_to', (string) $employeeId)
                      ->orWhereJsonContains('assigned_to', (int) $employeeId);
            })
            ->get();
        if ($allUserTasks->isEmpty()) {
            return 1.2; // Small base boost for critical task if no history
        }

        $totalUserTasks = $allUserTasks->count();
        $failedUserTasks = 0;
        $now = Carbon::now();

        foreach ($allUserTasks as $ut) {
            $isExpired = $now->gt(Carbon::parse($ut->end_date));
            // Calculate progress percent
            $totalSub = count($ut->tasks ?? []);
            
            // Fetch list of progress logs
            $progressRecord = TaskProgress::where('task_id', $ut->id)
                ->where('user_id', $employeeId)
                ->where('approval_status', 'approved')
                ->orderBy('created_at', 'desc')
                ->first();
                
            $completedSub = $progressRecord ? count(array_filter($progressRecord->task_completion ?? [])) : 0;
            $percent = $totalSub > 0 ? round(($completedSub / $totalSub) * 100) : 0;

            if ($isExpired && $percent < 100) {
                $failedUserTasks++;
            }
        }

        $failureRate = $totalUserTasks > 0 ? ($failedUserTasks / $totalUserTasks) : 0;

        // Scaling rule: baseline penalty multiplied by (1.0 + 2.0 * failureRate)
        // Ranges from 1.0 (perfect track record) to 3.0 (100% failure rate)
        return round(1.0 + (2.0 * $failureRate), 2);
    }

    /**
     * Classify if the task is critical using a simple Naive Bayes model.
     * Features: department, task_type, overall_priority
     * Target Label: failure (is_expired && progress < 100)
     */
    public function classifyTaskAsCritical(SalesmanTask $targetTask): bool
    {
        $now = Carbon::now();
        // Fetch all historical expired tasks (this serves as our training dataset)
        $historicalTasks = SalesmanTask::where('end_date', '<', $now->toDateString())->get();

        if ($historicalTasks->count() < 5) {
            // Under-seeded path: Fallback to heuristic rules
            // Heuristic: If it has high priority or is a daily task in crucial departments
            return $targetTask->overall_priority === 'high' || $targetTask->task_type === 'daily';
        }

        $failures = 0;
        $successes = 0;

        // Count priors and features given class
        $featureCounts = [
            'fail' => [
                'department' => [],
                'task_type' => [],
                'overall_priority' => [],
            ],
            'success' => [
                'department' => [],
                'task_type' => [],
                'overall_priority' => [],
            ]
        ];

        foreach ($historicalTasks as $ht) {
            $assignees = $ht->assigned_to ?? [];
            $isTaskFailed = false;

            if (empty($assignees)) {
                continue;
            }

            $totalSub = count($ht->tasks ?? []);

            foreach ($assignees as $assigneeId) {
                $progressRecord = TaskProgress::where('task_id', $ht->id)
                    ->where('user_id', $assigneeId)
                    ->where('approval_status', 'approved')
                    ->orderBy('created_at', 'desc')
                    ->first();
                $completedSub = $progressRecord ? count(array_filter($progressRecord->task_completion ?? [])) : 0;
                $percent = $totalSub > 0 ? round(($completedSub / $totalSub) * 100) : 0;

                if ($percent < 100) {
                    $isTaskFailed = true;
                    break;
                }
            }

            $class = $isTaskFailed ? 'fail' : 'success';
            if ($class === 'fail') {
                $failures++;
            } else {
                $successes++;
            }

            // Record features
            $dept = $ht->department ?? 'OES';
            $type = $ht->task_type ?? 'daily';
            $priority = $ht->overall_priority ?? 'medium';

            $featureCounts[$class]['department'][$dept] = ($featureCounts[$class]['department'][$dept] ?? 0) + 1;
            $featureCounts[$class]['task_type'][$type] = ($featureCounts[$class]['task_type'][$type] ?? 0) + 1;
            $featureCounts[$class]['overall_priority'][$priority] = ($featureCounts[$class]['overall_priority'][$priority] ?? 0) + 1;
        }

        // Calculate Naive Bayes score for targetTask
        $targetDept = $targetTask->department ?? 'OES';
        $targetType = $targetTask->task_type ?? 'daily';
        $targetPriority = $targetTask->overall_priority ?? 'medium';

        $totalRecords = $failures + $successes;
        $pFail = ($failures + 1) / ($totalRecords + 2); // Laplace smoothing
        $pSuccess = ($successes + 1) / ($totalRecords + 2);

        // Feature probabilities with Laplace smoothing
        $pDeptFail = (($featureCounts['fail']['department'][$targetDept] ?? 0) + 1) / ($failures + 5); 
        $pDeptSuccess = (($featureCounts['success']['department'][$targetDept] ?? 0) + 1) / ($successes + 5);

        $pTypeFail = (($featureCounts['fail']['task_type'][$targetType] ?? 0) + 1) / ($failures + 4); 
        $pTypeSuccess = (($featureCounts['success']['task_type'][$targetType] ?? 0) + 1) / ($successes + 4);

        $pPriorityFail = (($featureCounts['fail']['overall_priority'][$targetPriority] ?? 0) + 1) / ($failures + 3); 
        $pPrioritySuccess = (($featureCounts['success']['overall_priority'][$targetPriority] ?? 0) + 1) / ($successes + 3);

        $scoreFail = $pFail * $pDeptFail * $pTypeFail * $pPriorityFail;
        $scoreSuccess = $pSuccess * $pDeptSuccess * $pTypeSuccess * $pPrioritySuccess;

        return ($scoreFail > $scoreSuccess) || ($targetPriority === 'high');
    }
}
