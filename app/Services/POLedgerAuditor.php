<?php

namespace App\Services;

use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Log;

class POLedgerAuditor
{
    /**
     * Audit a new PO amount against historical vendor data for the same department.
     *
     * @param string $department The department code (e.g. OES, OT, etc.)
     * @param float $amount The new PO amount
     * @param string $description The description of items
     * @return bool True if an anomalous pricing spike is detected
     */
    public function detectAnomaly(string $department, float $amount, string $description = ''): bool
    {
        // 1. Establish floor: standard items under 10,000 PKR are never considered anomalies
        if ($amount < 10000.00) {
            return false;
        }

        // 2. Retrieve history of approved purchase orders for the same department
        $historicalAmounts = PurchaseOrder::where('department', $department)
            ->where('status', 'approved')
            ->pluck('amount')
            ->map(fn($val) => (float) $val)
            ->toArray();

        $count = count($historicalAmounts);

        // 3. Heuristic comparison if history is sparse
        if ($count === 0) {
            Log::info("POLedgerAuditor: No historical approved POs for department {$department}. No anomaly detected.");
            return false;
        }

        $mean = array_sum($historicalAmounts) / $count;

        if ($count < 3) {
            // Sparse history fallback: check if amount is more than 2.0x the average
            $isSpike = $amount > ($mean * 2.0);
            Log::info("POLedgerAuditor: Sparse history ({$count} items). Mean: {$mean}. Amount: {$amount}. Spike: " . ($isSpike ? 'YES' : 'NO'));
            return $isSpike;
        }

        // 4. Detailed standard deviation calculation
        $variance = 0.0;
        foreach ($historicalAmounts as $val) {
            $variance += pow($val - $mean, 2);
        }
        $stdDev = sqrt($variance / $count);

        // Define anomaly: Amount must be > 1.5x the mean AND > mean + 1.5 * standard deviations
        $threshold = $mean + (1.5 * $stdDev);
        $isSpike = ($amount > ($mean * 1.5)) && ($amount > $threshold);

        Log::info("POLedgerAuditor: Audited PO. Department: {$department}. Mean: {$mean}. StdDev: {$stdDev}. Threshold: {$threshold}. Amount: {$amount}. Flagged: " . ($isSpike ? 'YES' : 'NO'));

        return $isSpike;
    }
}
