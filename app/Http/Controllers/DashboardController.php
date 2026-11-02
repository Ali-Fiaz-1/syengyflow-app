<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\Expense;
use App\Models\Invoicuse;
use App\Models\EmployeeDetail;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:dashboard-view')->only(['index']);
    $this->middleware('permission:dashboard-summary')->only(['summary']);
    $this->middleware('permission:dashboard-departments')->only(['departments']);
     $this->middleware('permission:all-routes')->only(['allroutes']);

}

    public function departments()
    {
        $departments = [
            'OES' => 'Oya Engineering Service',
            'OG'  => 'Oya Group',
            'AT'  => 'Abdullah Traders',
            'OT'  => 'Oya Technologies',
            'OTR' => 'Oya Training',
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
        'OES' => 'Oya Engineering Service',
        'OG'  => 'Oya Group',
        'AT'  => 'Abdullah Traders',
        'OT'  => 'Oya Technologies',
        'OTR' => 'Oya Training',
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

        $profitLoss = $invoiceAmount - $expenseAmount ;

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
public function allroutes()
{
    $departments = [
        'OES' => 'Oya Engineering Services',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders',
        'OT'  => 'Oya Technologies',
        'OTR' => 'Oya Training Center',
    ];

    $employeeCounts = EmployeeDetail::select('department')
        ->selectRaw('COUNT(*) as total')
        ->groupBy('department')
        ->pluck('total', 'department');

    $totalEmployees = $employeeCounts->sum();
    $totalDepartments = count($departments); 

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

        $profitLoss = $invoiceAmount - $expenseAmount ;

        $employeeCount = $employeeCounts[$key] ?? 0;

        $totalPO += $poAmount;
        $totalExpense += $expenseAmount;
        $totalInvoice += $invoiceAmount;
        $totalProfitLoss += $profitLoss;

        $deptStats[] = [
            'code' => $key,
            'name' => $name,
            'employees' => $employeeCount,
            'poAmount' => $poAmount,
            'expenseAmount' => $expenseAmount,
            'invoiceAmount' => $invoiceAmount,
            'profitLoss' => $profitLoss,
        ];
    }

    // Run Liquidity Forecaster
    $forecaster = new \App\Services\LiquidityForecaster();
    $liquidityAlerts = [];
    foreach ($departments as $key => $name) {
        $forecast = $forecaster->forecastDepartmentLiquidity($key);
        if ($forecast['warn_this_month']) {
            $liquidityAlerts[] = [
                'code' => $key,
                'name' => $name,
                'days_remaining' => $forecast['days_remaining'],
                'exhaustion_date' => $forecast['projected_exhaustion_date'],
                'balance' => $forecast['current_balance'],
                'burn_rate' => $forecast['daily_burn_rate'],
                'status' => $forecast['status']
            ];
        }
    }

    // Run Executive narrative summary generator
    $summaryGenerator = new \App\Services\FinancialHealthSummaryGenerator();
    $financialSummary = $summaryGenerator->generateSummary();

    // Fetch Compliance Variances
    $complianceVariances = \App\Models\ComplianceVariance::with('user.employeeDetail')
        ->orderBy('created_at', 'desc')
        ->get();
    $complianceStats = [
        'total' => $complianceVariances->count(),
        'variances' => $complianceVariances->where('status', 'variance')->count(),
        'compliant' => $complianceVariances->where('status', 'compliant')->count(),
    ];

    return view('all-routes', compact(
        'departments',
        'deptStats',
        'employeeCounts',
        'totalEmployees',
        'totalDepartments', 
        'totalPO',
        'totalExpense',
        'totalInvoice',
        'totalProfitLoss',
        'liquidityAlerts',
        'financialSummary',
        'complianceVariances',
        'complianceStats'
    ));
}


}
