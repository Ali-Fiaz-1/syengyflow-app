<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Expense;
use App\Models\PurchaseOrder;
use App\Models\PendingPurchaseOrder;
use Illuminate\Support\Facades\Log;

class FinancialHealthSummaryGenerator
{
    /**
     * Generates a professional, objective executive narrative snapshot of company financial health.
     *
     * @return string
     */
    public function generateSummary(): string
    {
        // 1. Fetch real-time values from the database
        $totalInvoices = (float) Invoice::sum('amount');
        $totalExpenses = (float) Expense::sum('amount');
        
        $totalApprovedPOs = (float) PurchaseOrder::where('status', 'approved')->sum('amount');
        $totalPendingPOs = (float) PendingPurchaseOrder::sum('amount');

        $netProfit = $totalInvoices - $totalExpenses;
        $profitMargin = $totalInvoices > 0 ? ($netProfit / $totalInvoices) * 100 : 0;

        // 2. Identify departmental high/low performance
        $departments = [
            'OES' => 'Oya Engineering Service',
            'OG'  => 'Oya Group',
            'AT'  => 'Abdullah Traders',
            'OT'  => 'Oya Technologies',
            'OTR' => 'Oya Training',
        ];

        $highestDeptName = '';
        $highestDeptProfit = -9999999999;
        $lowestDeptName = '';
        $lowestDeptProfit = 9999999999;

        foreach ($departments as $key => $name) {
            $depInvoice = (float) Invoice::where('division_code', $key)->sum('amount');
            $depExpense = (float) Expense::where('division_code', $key)->sum('amount');
            $depProfit = $depInvoice - $depExpense;

            if ($depProfit > $highestDeptProfit) {
                $highestDeptProfit = $depProfit;
                $highestDeptName = $name;
            }
            if ($depProfit < $lowestDeptProfit) {
                $lowestDeptProfit = $depProfit;
                $lowestDeptName = $name;
            }
        }

        // 3. Construct Narrative Snapshot
        $p1 = sprintf(
            "Executive Overview: SynergyFlow exhibits a %s financial structure. The global ledger registers ₨ %s in total invoiced revenues against ₨ %s in actual operating expenses. This results in a raw net profit of ₨ %s, representing a net profit margin of %s%%.",
            $profitMargin > 20 ? 'remarkably healthy' : ($profitMargin > 0 ? 'generally stable but moderate' : 'strained'),
            number_format($totalInvoices, 2),
            number_format($totalExpenses, 2),
            number_format($netProfit, 2),
            number_format($profitMargin, 1)
        );

        $p2 = sprintf(
            "Liability Commitments: Outstanding approved purchase order contracts represent a projected capital commitment of ₨ %s. Additionally, ₨ %s in pending purchase orders are currently awaiting administrative scan. Cross-ledger analysis signals that approved PO liabilities represent %s%% of existing net cash margins, indicating a %s exposure to credit risk.",
            number_format($totalApprovedPOs, 2),
            number_format($totalPendingPOs, 2),
            $netProfit != 0 ? number_format(abs(($totalApprovedPOs / $netProfit) * 100), 1) : '100.0',
            ($totalApprovedPOs > $netProfit) ? 'high' : 'controlled'
        );

        $p3 = sprintf(
            "Departmental Performance: The highest-performing profit center is %s with a positive division surplus. Conversely, %s reports the most significant cost offset or profit deficit in relation to its local revenue stream.",
            $highestDeptName,
            $lowestDeptName
        );

        $recommendation = '';
        if ($profitMargin < 10) {
            $recommendation = "Fiscal Advice: Operating margins are narrow. It is highly recommended to throttle non-essential purchasing and review the highest cost center's procurement trends.";
        } elseif ($totalApprovedPOs > $netProfit) {
            $recommendation = "Fiscal Advice: Outstanding PO liabilities exceed direct net cash profits. Secure cash reserves or expedite pending invoice collections to maintain working capital.";
        } else {
            $recommendation = "Fiscal Advice: Liquidity remains healthy with sufficient margin to cover current liabilities. Expansion budgets or strategic equipment investments can be safely accommodated.";
        }

        $summary = $p1 . "\n\n" . $p2 . "\n\n" . $p3 . "\n\n" . $recommendation;

        Log::info("FinancialHealthSummaryGenerator: Generated narrative summary.");

        return $summary;
    }
}
