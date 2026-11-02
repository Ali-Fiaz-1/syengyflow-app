<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BillOCRParser;
use App\Services\POLedgerAuditor;
use App\Services\LiquidityForecaster;
use App\Services\FinancialHealthSummaryGenerator;
use App\Models\PurchaseOrder;
use App\Models\PendingPurchaseOrder;
use App\Models\Employee;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TestFinancials extends Command
{
    protected $signature = 'test:financials';
    protected $description = 'Verify the OCR parser, PO ledger validation, Petty cash forecasting, and financial summaries.';

    public function handle()
    {
        $this->info("==============================================");
        $this->info("   SynergyFlow Financial Module Verification ");
        $this->info("==============================================");

        DB::beginTransaction();

        try {
            // Task 1: Verify OCR Heuristic and Mock Parser
            $this->verifyOCRParser();

            // Task 2: Verify PO Ledger Pricing Anomaly Detection
            $this->verifyPOLedgerValidation();

            // Task 3: Verify Petty Cash Liquidity Warning Time-Series
            $this->verifyPettyCashForecasting();

            // Task 4: Verify Financial Executive Narrative Summary
            $this->verifyFinancialHealthSummary();

            // Task 5: Verify Reading Compliance & Behavior Variance Logging
            $this->verifyComplianceAuditing();

            $this->info("");
            $this->green("All Financial Module checks successfully passed!");
            $this->info("Rolling back database transaction to preserve clean state.");
            DB::rollBack();
            return Command::SUCCESS;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("\n❌ Verification Failed: " . $e->getMessage());
            $this->error($e->getTraceAsString());
            return Command::FAILURE;
        }
    }

    private function verifyOCRParser()
    {
        $this->info("\n--- 1. Testing OCR Bill Parser ---");
        $parser = new BillOCRParser();

        // Test Mock Invoice A
        $resA = $parser->parse('', 'mock_invoice_at_25000.png');
        $this->assertEquals('Abdullah Traders', $resA['client_name'], "Invoice A Client");
        $this->assertEquals(25000.00, $resA['amount'], "Invoice A Amount");
        $this->assertEquals('Office_Expense', $resA['expense_category'], "Invoice A Category");
        $this->green("✔ Mock Invoice AT 25000 matched correctly.");

        // Test Mock Invoice B
        $resB = $parser->parse('', 'mock_invoice_oes_5000.png');
        $this->assertEquals('Oya Engineering Service', $resB['client_name'], "Invoice B Client");
        $this->assertEquals(5000.00, $resB['amount'], "Invoice B Amount");
        $this->assertEquals('Project_Expense', $resB['expense_category'], "Invoice B Category");
        $this->green("✔ Mock Invoice OES 5000 matched correctly.");

        // Test Heuristics text parsing
        $ocrText = "Client Name: Oya Technologies\nDate: 2026-07-02\nTotal Amount Due: PKR 15,250.00\nItems: Solar Cables and Inverter installation panel";
        $resC = $parser->parse($ocrText);
        $this->assertEquals('Oya Technologies', $resC['client_name'], "Heuristic Client");
        $this->assertEquals(15250.00, $resC['amount'], "Heuristic Amount");
        $this->assertEquals('Project_Expense', $resC['expense_category'], "Heuristic Category");
        $this->green("✔ Heuristics regex invoice text parsing succeeded.");
    }

    private function verifyPOLedgerValidation()
    {
        $this->info("\n--- 2. Testing PO Ledger Pricing Anomaly ---");
        $auditor = new POLedgerAuditor();
        $dept = 'OT';

        // Clean out any existing approved POs for OT in this transaction
        PurchaseOrder::where('department', $dept)->delete();

        // Create baseline POs: 3 orders of amount 20,000
        for ($i = 0; $i < 3; $i++) {
            PurchaseOrder::create([
                'po_number' => 'TEST-PO-' . $i . '-' . time() . '-' . rand(100, 999),
                'department' => $dept,
                'project_name' => 'Solar Site ' . $i,
                'client_name' => 'Oya Tech Client',
                'user_email' => 'tech@oyagroup.com',
                'description' => 'Baseline solar cables purchase',
                'amount' => 20000.00,
                'po_date' => Carbon::now()->toDateString(),
                'status' => 'approved'
            ]);
        }

        // Test cases:
        // A. Standard PO, amount 21,000 (Very close to mean 20,000, stddev = 0)
        // Check anomaly: expect false
        $isAnomalyNormal = $auditor->detectAnomaly($dept, 21000.00, 'Baseline item');
        $this->assertEquals(false, $isAnomalyNormal, "Standard PO pricing check");
        $this->green("✔ Normal PO validation success: Not flagged.");

        // B. Anomaly PO, amount 150,000 (Spike! Much larger than 1.5 * 20,000)
        // Check anomaly: expect true
        $isAnomalySpike = $auditor->detectAnomaly($dept, 150000.00, 'Anomalous item');
        $this->assertEquals(true, $isAnomalySpike, "Pricing spike anomaly check");
        $this->green("✔ pricing spike validation success: Flagged as pricing anomaly.");
    }

    private function verifyPettyCashForecasting()
    {
        $this->info("\n--- 3. Testing Petty Cash Forecasting ---");
        $dept = 'OTR';

        // Setup test employee and expenses in this transaction
        // First delete previous matching OTR employees/expenses to prevent interference
        Expense::where('division_code', $dept)->delete();
        Employee::where('department', $dept)->delete();

        $employee = Employee::create([
            'name' => 'Test Forecaster Employee',
            'employee_id' => 9999,
            'department' => $dept,
            'initial_balance' => 5000.00,
            'remaining_balance' => 200.00, // low balance
            'employee_email' => 'forecaster@oyagroup.com',
            'user_id' => 1 // assumed system root user id
        ]);

        // Register 10 expenses of 80 PKR over the last 10 days
        // Total = 800 PKR spent in 10 days -> burn velocity of 80 PKR/day
        for ($i = 1; $i <= 10; $i++) {
            Expense::create([
                'employee_id' => $employee->id,
                'division_code' => $dept,
                'tracking_number' => 'TRK' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'project_name' => 'Training Program',
                'client_name' => 'Oya Training',
                'expense_category' => 'Office_Expense',
                'expense_subcategory' => 'Admin_Office_Supplies_Consumables',
                'expense_nested_subcategory' => 'Stationery (pens, papers, files)',
                'mode_of_payment' => 'Cash',
                'amount' => 80.00,
                'date' => Carbon::now()->subDays($i)->toDateString(),
                'bill_status' => 'Pending',
                'paid_by' => 'Employee'
            ]);
        }

        // Run Forecaster
        $forecaster = new LiquidityForecaster();
        $forecast = $forecaster->forecastDepartmentLiquidity($dept);

        $this->assertEquals(200.00, $forecast['current_balance'], "Current balance mismatch");
        
        // Assert warn_this_month is true since remaining balance 1000 / burn rate 80 = 12.5 days left,
        // which will exhaust before end of active calendar month (more than 12 days left)
        $this->assertEquals(true, $forecast['warn_this_month'], "Liquidity warning flag should be raised");
        $this->green("✔ Petty Cash forecast validation success: exhaustion warnings correctly predicted.");
    }

    private function verifyFinancialHealthSummary()
    {
        $this->info("\n--- 4. Testing Financial Narrative Generator ---");
        $generator = new FinancialHealthSummaryGenerator();
        $summary = $generator->generateSummary();

        $this->assertNotEmpty($summary, "Summary narrative text");
        $this->assertTrue(str_contains($summary, "Executive Overview"), "Narrative section headers checks");
        $this->assertTrue(str_contains($summary, "Liability Commitments"), "Narrative liabilities checks");
        
        $this->green("✔ Health Summary narrative successfully constructed.");
        $this->info("Narrative Output Preview:\n" . $summary);
    }

    private function verifyComplianceAuditing()
    {
        $this->info("\n--- 5. Testing Policy Reading Compliance ---");

        // Resolve or create a mock user
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'test_comply@synergyflow.com'],
            ['name' => 'Comply Test User', 'password' => bcrypt('password')]
        );
        
        // Log in the user in session mock for Auth::user()
        \Illuminate\Support\Facades\Auth::login($user);

        // Test Scenario A: Compliant User (18 seconds, 95% scroll)
        $reqA = new \Illuminate\Http\Request([
            'policy_name' => 'Test Safety Policy',
            'time_spent_seconds' => 18,
            'scrolled_percentage' => 95,
            'status' => 'compliant',
            'variance_reason' => null
        ]);

        $controller = new \App\Http\Controllers\ComplianceController();
        $responseA = $controller->acknowledge($reqA);
        $dataA = $responseA->getData();

        $this->assertEquals('success', $dataA->status, "Response status should be success");
        $this->assertEquals('compliant', $dataA->data->status, "Compliance status check");
        $this->green("✔ Compliant policy acknowledgment: Logged successfully.");

        // Test Scenario B: Non-Compliant User (3 seconds, 15% scroll)
        $reqB = new \Illuminate\Http\Request([
            'policy_name' => 'Test Safety Policy',
            'time_spent_seconds' => 3,
            'scrolled_percentage' => 15,
            'status' => 'variance',
            'variance_reason' => 'Instant click (3s), Incomplete scroll (15%)'
        ]);

        $responseB = $controller->acknowledge($reqB);
        $dataB = $responseB->getData();

        $this->assertEquals('success', $dataB->status, "Response status should be success");
        $this->assertEquals('variance', $dataB->data->status, "Compliance variance verification");
        $this->assertEquals('Instant click (3s), Incomplete scroll (15%)', $dataB->data->variance_reason, "Variance validation reasons check");
        $this->green("✔ Compliance variance logged correctly on instant click.");
    }

    /**
     * Assertion Helpers
     */
    private function assertEquals($expected, $actual, $name)
    {
        if ($expected !== $actual) {
            throw new \Exception("Assert failed: {$name}. Expected: " . var_export($expected, true) . ", got: " . var_export($actual, true));
        }
    }

    private function assertTrue($condition, $name)
    {
        if (!$condition) {
            throw new \Exception("Assert failed: {$name}. Expected condition to be true.");
        }
    }

    private function assertNotEmpty($value, $name)
    {
        if (empty($value)) {
            throw new \Exception("Assert failed: {$name} is empty.");
        }
    }

    private function green($text)
    {
        $this->line("\x1B[32m" . $text . "\x1B[0m");
    }
}
