<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Target;
use App\Models\User;
use App\Models\Employee;
use App\Services\VelocityRegressor;
use App\Mail\TargetProactiveWarningMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class PredictMisses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kpi:predict-misses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyze target completion velocity and send warning emails for targets expiring in 10 days.';

    /**
     * Execute the console command.
     */
    public function handle(VelocityRegressor $regressor)
    {
        $this->info("Analyzing active KPI targets for completion predictions...");

        $today = Carbon::now()->startOfDay();

        // Get all targets that have not completed (obtain_target < total_target)
        // and are expiring in exactly 10 days
        $targets = Target::whereColumn('obtain_target', '<', 'total_target')
            ->get();

        $processedCount = 0;
        $warningCount = 0;

        foreach ($targets as $target) {
            $endDate = Carbon::parse($target->end_date)->startOfDay();
            $daysRemaining = $today->diffInDays($endDate, false);

            // Check if exactly 10 days remaining
            if ($daysRemaining !== 10) {
                continue;
            }

            $processedCount++;
            
            // Run prediction
            $prediction = $regressor->predict($target);

            if ($prediction['is_on_track_to_miss']) {
                $this->warn("Salesperson {$target->employee_name} is on track to miss target ID {$target->id}. Predicted percentage: {$prediction['predicted_percentage']}%");
                
                // Determine Team Lead
                $employeeRecord = Employee::where('user_id', $target->employee_id)->first();
                $teamLead = $employeeRecord ? User::find($employeeRecord->team_lead_id) : null;
                
                if (!$teamLead) {
                    $teamLead = User::find($target->created_by);
                }

                if ($teamLead && $teamLead->email) {
                    Mail::to($teamLead->email)->send(
                        new TargetProactiveWarningMail($target, $prediction['predicted_percentage'], $daysRemaining)
                    );
                    $this->info("Proactive warning email sent to Team Lead: {$teamLead->email}");
                    $warningCount++;
                } else {
                    $this->error("No valid Team Lead found/email configured for target ID {$target->id}.");
                }
            } else {
                $this->info("Salesperson {$target->employee_name} is on track to hit/exceed target. Project completion: {$prediction['predicted_percentage']}%");
            }
        }

        $this->info("Analyzed {$processedCount} targets expiring in 10 days. Sent {$warningCount} warnings.");
    }
}
