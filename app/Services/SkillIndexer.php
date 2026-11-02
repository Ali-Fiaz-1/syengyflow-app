<?php

namespace App\Services;

use App\Models\DesignationSkill;
use App\Models\SalesmanTask;
use App\Models\TaskProgress;
use Carbon\Carbon;

class SkillIndexer
{
    /**
     * Parse the employee's active task completion metrics and adjust their role-based proficiency indexes in real time.
     *
     * @param int $employeeId
     * @return void
     */
    public function adjustSkillsForEmployee(int $employeeId): void
    {
        $skills = DesignationSkill::where('employee_id', $employeeId)->get();

        if ($skills->isEmpty()) {
            return;
        }

        $now = Carbon::now();

        // 1. Fetch active tasks where starting date is <= today and ending date is >= today (or start_date is null/passed)
        $activeTasks = SalesmanTask::where(function ($query) use ($employeeId) {
                $query->whereJsonContains('assigned_to', (string) $employeeId)
                      ->orWhereJsonContains('assigned_to', (int) $employeeId);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', $now->toDateString());
            })
            ->get();

        $totalActiveSubtasks = 0;
        $completedActiveSubtasks = 0;

        foreach ($activeTasks as $task) {
            $subtasks = $task->tasks ?? [];
            $totalSub = count($subtasks);
            if ($totalSub === 0) {
                continue;
            }

            // Exclude already completed tasks (if overall progress is 100%) to focus on active workload
            // Let's compute local progress
            $latestProgress = TaskProgress::where('task_id', $task->id)
                ->where('user_id', $employeeId)
                ->where('approval_status', 'approved')
                ->orderBy('created_at', 'desc')
                ->first();

            $completedSub = $latestProgress ? count(array_filter($latestProgress->task_completion ?? [])) : 0;
            $percent = round(($completedSub / $totalSub) * 100);

            if ($percent >= 100) {
                continue; // Skip because it is fully completed
            }

            $totalActiveSubtasks += $totalSub;
            $completedActiveSubtasks += $completedSub;
        }

        // Active completion ratio: completed active subtasks relative to total active subtasks
        if ($totalActiveSubtasks > 0) {
            $activeCompletionRatio = $completedActiveSubtasks / $totalActiveSubtasks;
        } else {
            $activeCompletionRatio = 1.0; // If no active tasks are pending/in progress, assume they are fully aligned
        }

        // 2. Adjust designation knowledge ratio
        foreach ($skills as $skill) {
            // First align baseline if never set
            if (is_null($skill->baseline_knowledge_percentage)) {
                $skill->baseline_knowledge_percentage = $skill->knowledge_percentage;
            }

            $baseline = floatval($skill->baseline_knowledge_percentage);

            // Formulation: Performance multiplier scale.
            // If active task completion is 100%, skill index equals 100% of baseline.
            // If active task completion is 0%, skill index drops to 70% of baseline.
            $adjustedPercentage = $baseline * (0.7 + (0.3 * $activeCompletionRatio));
            $adjustedPercentage = max(0.00, min(100.00, $adjustedPercentage));

            $skill->knowledge_percentage = round($adjustedPercentage, 2);
            $skill->save();
        }
    }
}
