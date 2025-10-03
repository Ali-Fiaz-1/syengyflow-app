<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\Expense;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function departments()
    {
        $departments = [
            'OES' => 'Ocentra Engineering Service',
            'OG'  => 'Ocentra Group',
            'AT'  => 'Abdullah Traders',
            'OT'  => 'Ocentra Technologies',
            'OTR' => 'Ocentra Training',
        ];

        $stats = [];

        foreach ($departments as $key => $name) {
            $approvedPOs = PurchaseOrder::where('department', $key)
                                ->where('status', 'approved')
                                ->get();
            $poAmount = $approvedPOs->sum('amount');

            $expenses = Expense::where('division_code', $key)->get();
            $expenseAmount = $expenses->sum('amount');

            $invoices = Invoice::where('division_code', $key)->get();
            $invoiceAmount = $invoices->sum('amount');

            $profitLoss = $poAmount - $expenseAmount + $invoiceAmount;

            $stats[] = [
                'code' => $key,
                'name' => $name,
                'poAmount' => $poAmount,
                'expenseAmount' => $expenseAmount,
                'invoiceAmount' => $invoiceAmount,
                'profitLoss' => $profitLoss,
            ];
        }

        return view('dashboard.departments', compact('stats'));
    }
    public function summary()
{
    $departments = [
        'OES' => 'Ocentra Engineering Service',
        'OG'  => 'Ocentra Group',
        'AT'  => 'Abdullah Traders',
        'OT'  => 'Ocentra Technologies',
        'OTR' => 'Ocentra Training',
    ];

    $totalPO = 0;
    $totalExpense = 0;
    $totalInvoice = 0;
    $totalProfitLoss = 0;

    $deptStats = [];

    foreach ($departments as $key => $name) {
        $poAmount = PurchaseOrder::where('department', $key)
                        ->where('status', 'approved')
                        ->sum('amount');

        $expenseAmount = Expense::where('division_code', $key)
                        ->sum('amount');

        $invoiceAmount = Invoice::where('division_code', $key)
                        ->sum('amount');

        $profitLoss = $poAmount - $expenseAmount + $invoiceAmount;

        // Aggregate totals
        $totalPO += $poAmount;
        $totalExpense += $expenseAmount;
        $totalInvoice += $invoiceAmount;
        $totalProfitLoss += $profitLoss;

        $deptStats[] = [
            'code' => $key,
            'name' => $name,
            'poAmount' => $poAmount,
            'expenseAmount' => $expenseAmount,
            'invoiceAmount' => $invoiceAmount,
            'profitLoss' => $profitLoss,
        ];
    }

    return view('dashboard.summary', compact(
        'deptStats', 'totalPO', 'totalExpense', 'totalInvoice', 'totalProfitLoss'
    ));
}

}
