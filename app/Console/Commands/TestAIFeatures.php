<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Employee;
use App\Models\Target;
use App\Models\SalesmanTask;
use App\Models\TaskProgress;
use App\Models\DesignationSkill;
use App\Services\VelocityRegressor;
use App\Services\PenaltyClassifier;
use App\Services\SkillIndexer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TestAIFeatures extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:ai';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify and test all implemented AI services (regression, classification, indexing).';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("========== STARTING AI FEATURES VERIFICATION TEST PASSPORTS ==========");

        DB::beginTransaction();

        try {
            // Setup dummy user
            $emailSuffix = time();
            $user = User::create([
                'name' => 'AI Test Employee ' . $emailSuffix,
                'email' => 'aitest' . $emailSuffix . '@example.com',
                'password' => bcrypt('password'),
            ]);

            $lead = User::create([
                'name' => 'AI Test Lead ' . $emailSuffix,
                'email' => 'ailead' . $emailSuffix . '@example.com',
                'password' => bcrypt('password'),
            ]);

            $employeeRecord = Employee::create([
                'name' => 'AI Test Employee ' . $emailSuffix,
                'employee_id' => $user->id,
                'employee_email' => 'aitest' . $emailSuffix . '@example.com',
                'department' => 'OES',
                'initial_balance' => 10,
                'remaining_balance' => 10,
                'user_id' => $user->id,
                'team_lead_id' => $lead->id,
            ]);

            // ==================== TEST 1: Velocity Regression ====================
            $this->info("Running Test 1: VelocityRegressor calculations...");

            // Create target expiring in exactly 10 days
            $target = Target::create([
                'division' => 'OES',
                'total_target' => 100,
                'obtain_target' => 30, // currently obtained 30%
                'percentage' => 30,
                'unit' => 'USD',
                'employee_id' => $user->id,
                'employee_name' => $user->name,
                'employee_email' => $user->email,
                'start_date' => Carbon::now()->subDays(20)->toDateString(), // 20 days ago
                'end_date' => Carbon::now()->addDays(10)->toDateString(),   // expiring in 10 days
                'created_by' => $lead->id,
            ]);

            // Create salesman task and approved task progress to train/simulate regression
            $task = SalesmanTask::create([
                'title' => 'Regression Target Task',
                'tasks' => ['Task A', 'Task B', 'Task C', 'Task D'],
                'task_priorities' => ['high', 'medium', 'low', 'low'],
                'assigned_to' => [$user->id],
                'team_lead_id' => $lead->id,
                'department' => 'OES',
                'task_type' => 'daily',
                'start_date' => Carbon::now()->subDays(20)->toDateString(),
                'end_date' => Carbon::now()->addDays(10)->toDateString(),
                'status' => 'in_progress',
                'overall_priority' => 'high',
            ]);

            // Create approved task progress updated 15 days ago with 25% completion (1/4 tasks completed)
            $prog1 = new TaskProgress([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'task_number' => 1,
                'task_completion' => [true, false, false, false],
                'comment' => 'Progress 1',
            ]);
            $prog1->approval_status = 'approved';
            $prog1->created_at = Carbon::now()->subDays(15);
            $prog1->save();

            // Create another approved task progress updated 5 days ago with 50% completion (2/4 tasks completed)
            $prog2 = new TaskProgress([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'task_number' => 2,
                'task_completion' => [true, true, false, false],
                'comment' => 'Progress 2',
            ]);
            $prog2->approval_status = 'approved';
            $prog2->created_at = Carbon::now()->subDays(5);
            $prog2->save();

            $regressor = new VelocityRegressor();
            $prediction = $regressor->predict($target);

            $this->info("Prediction Result for Expiring Target (In 10 Days):");
            $this->info("- Predicted Expiration Pct: {$prediction['predicted_percentage']}%");
            $this->info("- Is On Track to Miss: " . ($prediction['is_on_track_to_miss'] ? 'YES (Correct)' : 'NO'));
            $this->info("- Daily slope: {$prediction['daily_slope']}, Weekly slope: {$prediction['weekly_slope']}, Monthly slope: {$prediction['monthly_slope']}");

            if (!$prediction['is_on_track_to_miss']) {
                throw new \Exception("Regression Test Failed: Model falsely predicted on track!");
            }
            $this->info("✅ VelocityRegressor Test Passed!");

            // ==================== TEST 2: Penalty Optimization ====================
            $this->info("Running Test 2: PenaltyClassifier categorization and scaling...");

            // Create multiple historical tasks that expired and failed, to train Naive Bayes
            // This seeds the database with failed histories in OES department
            for ($i = 0; $i < 5; $i++) {
                $histTask = SalesmanTask::create([
                    'title' => "Past Failure $i",
                    'tasks' => ['Sub 1'],
                    'assigned_to' => [$user->id],
                    'team_lead_id' => $lead->id,
                    'department' => 'OES',
                    'task_type' => 'daily',
                    'start_date' => Carbon::now()->subDays(40)->toDateString(),
                    'end_date' => Carbon::now()->subDays(30)->toDateString(),
                    'status' => 'pending',
                    'overall_priority' => 'high',
                ]);
                $histTask->created_at = Carbon::now()->subDays(40);
                $histTask->save();

                // Incompleted approved progress logs
                $p = new TaskProgress([
                    'task_id' => $histTask->id,
                    'user_id' => $user->id,
                    'task_number' => 1,
                    'task_completion' => [false], // 0% progress
                    'comment' => 'Incomplete',
                ]);
                $p->approval_status = 'approved';
                $p->created_at = Carbon::now()->subDays(35);
                $p->save();
            }

            // Test if Naive Bayes classifies this type of task as critical and scales penalty
            $testTask = SalesmanTask::create([
                'title' => 'Crucial Test Task',
                'tasks' => ['S1'],
                'assigned_to' => [$user->id],
                'team_lead_id' => $lead->id,
                'department' => 'OES',
                'task_type' => 'daily',
                'status' => 'pending',
                'overall_priority' => 'high',
                'end_date' => Carbon::now()->subDays(1)->toDateString(), // Expired yesterday
            ]);

            $classifier = new PenaltyClassifier();
            $isCritical = $classifier->classifyTaskAsCritical($testTask);
            $scalingFactor = $classifier->getPenaltyScalingFactor($user->id, $testTask);

            $this->info("Classification and Penalty Scaling Result:");
            $this->info("- Task Category Criticality: " . ($isCritical ? 'CRITICAL (Correct)' : 'NORMAL'));
            $this->info("- Penalty Scaling Factor (Based on past failures): {$scalingFactor}x");

            if (!$isCritical || $scalingFactor <= 1.0) {
                throw new \Exception("Penalty Classifier Test Failed: Under-calculated scaling or missed criticality!");
            }
            $this->info("✅ PenaltyClassifier Test Passed!");

            // ==================== TEST 3: Skill Matrix Real-time adjustment ====================
            $this->info("Running Test 3: SkillIndexer matrix alignment...");

            // Create a baseline designation skill index
            $skill = DesignationSkill::create([
                'division' => 'OES',
                'employee_id' => $user->id,
                'employee_name' => $user->name,
                'employee_email' => $user->email,
                'designation' => 'Sales Representative',
                'knowledge_percentage' => 80.00, // Baseline knowledge percentage
                'baseline_knowledge_percentage' => 80.00,
                'created_by' => $lead->id,
            ]);

            // Currently, the employee has no active task progress (0% active completions)
            // The active task 'Regression Target Task' created in Test 1 is still active
            // Let's run skill alignment indexer
            $indexer = new SkillIndexer();
            $indexer->adjustSkillsForEmployee($user->id);

            // Re-fetch skill
            $skill->refresh();
            $this->info("Real-time skill index after alignment (with 0% active progress):");
            $this->info("- Adjusted Knowledge Pct: {$skill->knowledge_percentage}% (Expected: 56.00% [70% of 80.00%])");

            if ($skill->knowledge_percentage >= 80.00) {
                throw new \Exception("SkillIndexer Test Failed: Skill wasn't adjusted down for 0% active metrics!");
            }

            // Now, let's approve progress on active tasks and see if skill aligns back
            $prog3 = new TaskProgress([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'task_number' => 3,
                'task_completion' => [true, true, true, true], // 100% completed
                'comment' => 'Finished task A-D',
            ]);
            $prog3->approval_status = 'approved';
            $prog3->save();

            // Run indexer again
            $indexer->adjustSkillsForEmployee($user->id);

            $skill->refresh();
            $this->info("Real-time skill index after aligning 100% active task progress:");
            $this->info("- Re-aligned Knowledge Pct: {$skill->knowledge_percentage}% (Expected: 80.00%)");

            if ($skill->knowledge_percentage != 80.00) {
                throw new \Exception("SkillIndexer Test Failed: Skill did not align back to baseline!");
            }
            $this->info("✅ SkillIndexer Test Passed!");

            // ==================== TEST 4: Chatbot Enhancements & Conversational Lookups ====================
            $this->info("Running Test 4: Chatbot messages and auto-execution lookup NLU engine...");

            // Login user for authentication guard inside chatbotMessage
            \Illuminate\Support\Facades\Auth::login($user);

            $chatbotController = new \App\Http\Controllers\AIFormController();

            // 1. Submit leave request
            $leaveReq = new \Illuminate\Http\Request(['message' => 'Apply casual leave starting tomorrow 2 days because of dentist']);
            $leaveRes = $chatbotController->chatbotMessage($leaveReq);
            $leaveData = $leaveRes->getData();

            $this->info("Chatbot Leave response: " . $leaveData->message);
            if (!$leaveData->success || !$leaveData->action_executed || $leaveData->action_type !== 'leave') {
                throw new \Exception("Chatbot Test Failed: Failed to process leave application trigger!");
            }
            // Verify record created in DB
            $dbLeave = \App\Models\Leave::where('employee_email', $user->email)->where('leave_type', 'casual')->first();
            if (!$dbLeave || $dbLeave->total_days != 2) {
                throw new \Exception("Chatbot Test Failed: Leave record was not stored correctly in database.");
            }

            // 2. Submit target assignment
            $targetReq = new \Illuminate\Http\Request(['message' => "Assign sales target of 350000 PKR to {$user->name} in division OT by 2026-07-31"]);
            $targetRes = $chatbotController->chatbotMessage($targetReq);
            $targetData = $targetRes->getData();
            $this->info("Chatbot Target response: " . json_encode($targetData));
            if (!$targetData->success || !$targetData->action_executed || $targetData->action_type !== 'target') {
                throw new \Exception("Chatbot Test Failed: Failed to assign sales target trigger! Message: " . ($targetData->message ?? 'No Message'));
            }
            // Verify record created in DB
            $dbTarget = \App\Models\Target::where('employee_id', $user->id)->where('total_target', 350000)->first();
            if (!$dbTarget) {
                // Dump all targets in database for tracing
                $this->info("Targets in DB: " . json_encode(\App\Models\Target::all()));
                throw new \Exception("Chatbot Test Failed: Target record was not stored correctly in database.");
            }
            // 3. Submit expense registration (resolving Field 'division_code' doesn't have default value)
            $expenseReq = new \Illuminate\Http\Request(['message' => 'Submit expense of 800 PKR for team dinner']);
            $expenseRes = $chatbotController->chatbotMessage($expenseReq);
            $expenseData = $expenseRes->getData();

            $this->info("Chatbot Expense response: " . $expenseData->message);
            if (!$expenseData->success || !$expenseData->action_executed || $expenseData->action_type !== 'expense') {
                throw new \Exception("Chatbot Test Failed: Failed to submit expense trigger!");
            }
            // Verify record created in DB
            $dbExpense = \App\Models\Expense::where('amount', 800)->first();
            if (!$dbExpense || $dbExpense->expense_category !== 'Office_Expense') {
                throw new \Exception("Chatbot Test Failed: Expense record was not stored correctly or was missing parameters.");
            }

            // 4. Test Conversational Balance check
            $balanceReq = new \Illuminate\Http\Request(['message' => 'check cash balance']);
            $balanceRes = $chatbotController->chatbotMessage($balanceReq);
            $balanceData = $balanceRes->getData();

            $this->info("Chatbot Balance response: " . $balanceData->message);
            if (!$balanceData->success || strpos($balanceData->message, 'remaining petty cash balance') === false) {
                throw new \Exception("Chatbot Test Failed: Failed to retrieve petty cash balance.");
            }

            // 5. Test Conversational Target regression updates
            $regressReq = new \Illuminate\Http\Request(['message' => 'What is my target status regression?']);
            $regressRes = $chatbotController->chatbotMessage($regressReq);
            $regressData = $regressRes->getData();

            $this->info("Chatbot Target Projection response: " . $regressData->message);
            if (!$regressData->success || strpos($regressData->message, 'linear projection') === false) {
                throw new \Exception("Chatbot Test Failed: Failed to retrieve linear regression target metrics.");
            }

            // 6. Test Conversational Skills update
            $skillsReq = new \Illuminate\Http\Request(['message' => 'Show my skills proficiency matrix']);
            $skillsRes = $chatbotController->chatbotMessage($skillsReq);
            $skillsData = $skillsRes->getData();

            $this->info("Chatbot Skills Matrix response: " . $skillsData->message);
            if (!$skillsData->success || strpos($skillsData->message, 'proficiency status') === false) {
                throw new \Exception("Chatbot Test Failed: Failed to retrieve skills matrix rating.");
            }

            // 7. Test Conversational Compliance status
            // First log a dummy compliant compliance audit
            \App\Models\ComplianceVariance::create([
                'user_id' => $user->id,
                'policy_name' => 'Workplace Safety Policy v2',
                'status' => 'compliant',
                'time_spent_seconds' => 20,
                'scrolled_percentage' => 90,
                'user_agent' => 'ConsoleTest'
            ]);

            $complianceReq = new \Illuminate\Http\Request(['message' => 'Verify compliance statistics']);
            $complianceRes = $chatbotController->chatbotMessage($complianceReq);
            $complianceData = $complianceRes->getData();

            $this->info("Chatbot Compliance response: " . $complianceData->message);
            if (!$complianceData->success || strpos($complianceData->message, 'compliance audits') === false) {
                throw new \Exception("Chatbot Test Failed: Failed to retrieve reading compliance stats.");
            }

            // 8. Test Form Autofill NLU parsing for all new types
            $this->info("Running Test 8: Form Autofill NLU parser for all types...");
            $aiController = new \App\Http\Controllers\AIFormController();

            // i. target
            $tReq = new \Illuminate\Http\Request([
                'prompt' => 'Set total target of 450000 PKR under OES division obtain target is 15000 from today to 2026-08-30',
                'form_type' => 'target'
            ]);
            $tRes = $aiController->parseForm($tReq);
            $tData = $tRes->getData();
            $this->info("Autofill target parsed: " . json_encode($tData));
            if (!$tData->success || $tData->data->total_target != 450000 || $tData->data->division !== 'OES') {
                throw new \Exception("Autofill Test Failed: target parsing incorrect.");
            }

            // ii. skill
            $sReq = new \Illuminate\Http\Request([
                'prompt' => 'Employee is lead developer under OT division with skill index of 95% proficiency',
                'form_type' => 'skill'
            ]);
            $sRes = $aiController->parseForm($sReq);
            $sData = $sRes->getData();
            $this->info("Autofill skill parsed: " . json_encode($sData));
            if (!$sData->success || $sData->data->knowledge_percentage != 95 || $sData->data->division !== 'OT') {
                throw new \Exception("Autofill Test Failed: skill parsing incorrect.");
            }

            // iii. evaluation
            $eReq = new \Illuminate\Http\Request([
                'prompt' => 'Provide excellent rating score of 9 for Lead Developer under OES department',
                'form_type' => 'evaluation'
            ]);
            $eRes = $aiController->parseForm($eReq);
            $eData = $eRes->getData();
            $this->info("Autofill evaluation parsed: " . json_encode($eData));
            if (!$eData->success || $eData->data->quality_of_work != 9 || $eData->data->department !== 'OES') {
                throw new \Exception("Autofill Test Failed: evaluation parsing incorrect.");
            }

            // iv. purchase_order
            $poReq = new \Illuminate\Http\Request([
                'prompt' => 'Create OES purchase order for client Microsoft on project Azure, amount 450000 PKR, user email manager@work.com',
                'form_type' => 'purchase_order'
            ]);
            $poRes = $aiController->parseForm($poReq);
            $poData = $poRes->getData();
            $this->info("Autofill purchase_order parsed: " . json_encode($poData));
            if (!$poData->success || $poData->data->amount != 450000 || $poData->data->department !== 'OES' || $poData->data->client_name !== 'Microsoft') {
                throw new \Exception("Autofill Test Failed: purchase_order parsing incorrect.");
            }

            // v. task
            $taskReq = new \Illuminate\Http\Request([
                'prompt' => 'Assign daily task to build portal for client login, high priority under OTT division due end of month',
                'form_type' => 'task'
            ]);
            $taskRes = $aiController->parseForm($taskReq);
            $taskData = $taskRes->getData();
            $this->info("Autofill task parsed: " . json_encode($taskData));
            if (!$taskData->success || $taskData->data->overall_priority !== 'high' || $taskData->data->department !== 'OTT') {
                throw new \Exception("Autofill Test Failed: task parsing incorrect.");
            }

            // vi. attendance
            $attReq = new \Illuminate\Http\Request([
                'prompt' => 'Total 22 working days in month, 20 on time, 1 late less 15, 0 late more 15, 1 absents',
                'form_type' => 'attendance'
            ]);
            $attRes = $aiController->parseForm($attReq);
            $attData = $attRes->getData();
            $this->info("Autofill attendance parsed: " . json_encode($attData));
            if (!$attData->success || $attData->data->total_working_days != 22 || $attData->data->on_time_days != 20 || $attData->data->absent_days != 1) {
                throw new \Exception("Autofill Test Failed: attendance parsing incorrect.");
            }

            $this->info("✅ Powerful AI Chatbot Tests Passed!");

        } finally {
            // Rollback database changes to keep DB perfectly clean!
            DB::rollBack();
            $this->info("Database transaction rolled back. Sandbox environment remains pristine.");
        }

        $this->info("========== ALL TEST CASES COMPLETED SUCCESSFULLY ==========");
    }
}
