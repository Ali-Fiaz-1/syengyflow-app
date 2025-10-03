<?php
namespace App\Http\Controllers;
use App\Models\Expense;
use App\Models\Employee;
use App\Models\PendingExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\ExpenseApprovalRequest;
use App\Mail\ExpenseApproved;
use App\Mail\ExpenseRejected;
use App\Exports\ExpensesExport;
use Maatwebsite\Excel\Facades\Excel;
class ExpenseController extends Controller
{
public function exportExcel($department, $project, Request $request)
{
    return Excel::download(
        new ExpensesExport(
            $department,
            $project,
            $request->start_date,
            $request->end_date
        ),
        "expenses_{$department}_{$project}.xlsx"
    );
}

   public function index()
{
    $expenses = \App\Models\Expense::all();
    $pendingExpenses = \App\Models\PendingExpense::all();

    // Totals
    $totalExpenses = $expenses->count();
    $approvedExpenses = $expenses->where('status', 'approved')->count();
    $pendingExpensesCount = $expenses->where('status', 'pending')->count();
    $rejectedExpenses = $expenses->where('status', 'rejected')->count();

    // Amounts
    $stats = [
        'totalAmount'    => $expenses->sum('amount'),
        'approvedAmount' => $expenses->where('status', 'approved')->sum('amount'),
        'pendingAmount'  => $expenses->where('status', 'pending')->sum('amount'),
        'rejectedAmount' => $expenses->where('status', 'rejected')->sum('amount'),
    ];

    // Lists
    $approvedExpensesList = $expenses->where('status', 'approved');
    $pendingExpensesList  = $expenses->where('status', 'pending');
    $rejectedExpensesList = $expenses->where('status', 'rejected');

    return view('expenses.index', compact(
        'totalExpenses',
        'approvedExpenses',
        'pendingExpensesCount',
        'rejectedExpenses',
        'stats',
        'approvedExpensesList',
        'pendingExpensesList',
        'rejectedExpensesList'
    ));
}
public function departments()
{
    $divisionNames = [
        'OES' => 'Ocentra Engineering Service',
        'OG'  => 'Ocentra Group',
        'AT'  => 'Abdullah Traders',
        'OT'  => 'Ocentra Technologies',
        'OTR' => 'Ocentra Training',
    ];

    $stats = [];

    foreach ($divisionNames as $code => $name) {
        $approved = \App\Models\Expense::where('division_code', $code)->get();
        $approvedCount = $approved->count();
        $approvedAmount = $approved->sum('amount');

        $pending = \App\Models\PendingExpense::all(); 
        $pendingCount = $pending->count();
        $pendingAmount = \Schema::hasColumn('pending_expenses', 'amount') ? $pending->sum('amount') : 0;

        $rejectedCount = 0;
        $rejectedAmount = 0;

        $stats[] = [
            'code'          => $code,
            'name'          => $name,
            'totalExpenses' => $approvedCount + $pendingCount + $rejectedCount,
            'approved'      => $approvedCount,
            'pending'       => $pendingCount,
            'rejected'      => $rejectedCount,
            'totalAmount'   => $approvedAmount + $pendingAmount + $rejectedAmount,
        ];
    }

    return view('expenses.departments', compact('stats'));
}



    public function create()
    {
        $dept = session('verified_department');
        $vid  = session('verified_employee_id');
        if (!$dept || !$vid) {
           return redirect()->route('verify.form')->with('error','Please verify first.');

        }

        $employees = Employee::where('department', $dept)->orderBy('name')->get();
        $verifiedEmployee = Employee::with('teamLead')->findOrFail($vid);

        $divisionNames = [
            'OES'=>'Ocentra Engineering Service',
            'OG'=>'Ocentra Group',
            'AT'=>'Abdullah Traders',
            'OT'=>'Ocentra Technologies',
            'OTR'=>'Ocentra Training',
        ];
        
        return view('expenses.create', compact('employees','verifiedEmployee','dept','divisionNames'));
    }

    public function store(Request $request)
    {
        $dept = session('verified_department');
        $vid  = session('verified_employee_id');
        if (!$dept || !$vid) {
            return redirect()->route('expenses.verify.form')->with('error','Please verify first.');
        }

        $request->validate([
            'employee_id'             => 'required|exists:employees,id',
            'date'                    => 'required|date',
            'approved_by'             => 'nullable|string|max:190',
            'project_name'            => 'required|string|max:255',
            'client_name'             => 'nullable|string|max:255',
            'po_number'               => 'nullable|string|max:255',
            'expense_category'        => 'required|string|max:255',
            'expense_subcategory'     => 'nullable|string|max:255',
            'expense_nested_subcategory' => 'nullable|string|max:255',
            'amount'                  => 'required|numeric|min:1',
            'bill_status'             => 'required|in:Available,Not Available,Pending',
            'mode_of_payment'         => 'required|in:Cash,Cheque,Online',
            'paid_by'                 => 'required|string|max:255',
            'paid_by_other'           => 'nullable|string|max:255',
            'comment'                 => 'nullable|string',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        if ($employee->department !== $dept) {
            return back()->withErrors(['department'=>'Only your division employees allowed.'])->withInput();
        }

        DB::transaction(function () use ($request, $employee) {
            $division = $employee->department;

            // Tracking number generator
            $last = Expense::where('division_code', $division)
                ->select('tracking_number')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $nextSeq = 1;
            if ($last && preg_match('/^' . $division . '(\d{3,})$/', $last->tracking_number, $m)) {
                $nextSeq = intval($m[1]) + 1;
            }
            $tracking = $division . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

            Expense::create([
                'employee_id'                => $employee->id,
                'division_code'              => $division,
                'tracking_number'            => $tracking,
                'date'                       => $request->date,
                'approved_by'                => $request->approved_by,
                'project_name'               => $request->project_name,
                'client_name'                => $request->client_name,
                'po_number'                  => $request->po_number,
                'expense_category'           => $request->expense_category,
                'expense_subcategory'        => $request->expense_subcategory,
                'expense_nested_subcategory' => $request->expense_nested_subcategory,
                'amount'                     => $request->amount,
                'bill_status'                => $request->bill_status,
                'mode_of_payment'            => $request->mode_of_payment,
                'paid_by'                    => $request->paid_by,
                'paid_by_other'              => $request->paid_by_other,
                'comment'                    => $request->comment,
            ]);

            $employee->remaining_balance -= $request->amount;
            $employee->save();
        });

        return redirect()->route('expenses.index')->with('success','Expense saved successfully.');
    }

    public function submitForApproval(Request $request)
    {
        $dept = session('verified_department');
        $vid  = session('verified_employee_id');
        if (!$dept || !$vid) {
            return redirect()->route('expenses.verify.form')->with('error','Please verify first.');
        }

        $validated = $request->validate([
            'employee_id'                => 'required|exists:employees,id',
            'date'                       => 'required|date',
            'approved_by'                => 'nullable|string|max:190',
            'project_name'               => 'required|string|max:255',
            'client_name'                => 'nullable|string|max:255',
            'po_number'                  => 'nullable|string|max:255',
            'expense_category'           => 'required|string|max:255',
            'expense_subcategory'        => 'nullable|string|max:255',
            'expense_nested_subcategory' => 'nullable|string|max:255',
            'amount'                     => 'required|numeric|min:1',
            'bill_status'                => 'required|in:Available,Not Available,Pending',
            'mode_of_payment'            => 'required|in:Cash,Cheque,Online',
            'paid_by'                    => 'required|string|max:255',
            'paid_by_other'              => 'nullable|string|max:255',
            'comment'                    => 'nullable|string',
            'team_lead_email'            => 'required|email',
            'team_lead_name'             => 'required|string',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        if ($employee->department !== $dept) {
            return back()->withErrors(['department'=>'Only your division employees allowed.'])->withInput();
        }

        if ($request->amount > $employee->remaining_balance) {
            return back()->withErrors(['amount'=>'Expense amount cannot exceed remaining balance.'])->withInput();
        }

        $token = Str::random(60);

        $pendingExpense = PendingExpense::create([
            'token' => $token,
            'employee_id' => $request->employee_id,
            'data' => json_encode($validated),
            'team_lead_email' => $request->team_lead_email,
            'team_lead_name' => $request->team_lead_name,
            'status' => 'pending'
        ]);

        $approveUrl = route('expenses.approve', $token);
        $rejectUrl  = route('expenses.reject', $token);

        Mail::to($request->team_lead_email)->send(
            new ExpenseApprovalRequest($pendingExpense, $approveUrl, $rejectUrl)
        );

        return redirect()->route('expenses.index')->with('success', 'Expense submitted for approval.');
    }

    public function approve($token)
    {
        $pendingExpense = PendingExpense::where('token', $token)->firstOrFail();

        if ($pendingExpense->status !== 'pending') {
            return view('expenses.already-processed', compact('pendingExpense'));
        }

        $expenseData = json_decode($pendingExpense->data, true);
        $expense = null;

        DB::transaction(function () use ($expenseData, $pendingExpense, &$expense) {
            $employee = Employee::findOrFail($pendingExpense->employee_id);
            $division = $employee->department;

            $last = Expense::where('division_code', $division)
                ->select('tracking_number')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $nextSeq = 1;
            if ($last && preg_match('/^' . $division . '(\d{3,})$/', $last->tracking_number, $m)) {
                $nextSeq = intval($m[1]) + 1;
            }
            $tracking = $division . str_pad($nextSeq, 3, '0', STR_PAD_LEFT);

            // no status here
            $expense = Expense::create(array_merge($expenseData, [
                'employee_id'     => $employee->id,
                'division_code'   => $division,
                'tracking_number' => $tracking,
            ]));

            $employee->remaining_balance -= $expenseData['amount'];
            $employee->save();

            $pendingExpense->status = 'approved';
            $pendingExpense->approved_at = now();
            $pendingExpense->save();

            if (!empty($employee->employee_email)) {
                Mail::to($employee->employee_email)->send(new ExpenseApproved($expense));
            }
        });

        return view('expenses.approved', compact('expense'));
    }

    public function reject($token)
    {
        $pendingExpense = PendingExpense::where('token', $token)->firstOrFail();

        if ($pendingExpense->status !== 'pending') {
            return view('expenses.already-processed', compact('pendingExpense'));
        }

        $pendingExpense->status = 'rejected';
        $pendingExpense->rejected_at = now();
        $pendingExpense->save();

        $employee = Employee::findOrFail($pendingExpense->employee_id);

        if (!empty($employee->employee_email)) {
            Mail::to($employee->employee_email)->send(new ExpenseRejected($pendingExpense, $employee));
        }

        return redirect()->route('expenses.index')->with('error', 'Expense rejected.');
    }
public function myHistory(Request $request)
{
    $user = auth()->user();
    $employee = Employee::findOrFail($user->id);

    $query = Expense::where('employee_id', $employee->id)
        ->with('employee')
        ->orderBy('created_at', 'desc');

    // Apply date filter if provided
    if ($request->start_date && $request->end_date) {
        $query->whereBetween('date', [$request->start_date, $request->end_date]);
    }

    $expenses = $query->get()->groupBy('expense_category');

    // Totals per category
    $totalsQuery = Expense::where('employee_id', $employee->id);
    if ($request->start_date && $request->end_date) {
        $totalsQuery->whereBetween('date', [$request->start_date, $request->end_date]);
    }

    $totals = $totalsQuery->selectRaw("
        SUM(CASE WHEN expense_category = 'Office_Expense' THEN amount ELSE 0 END) as office,
        SUM(CASE WHEN expense_category = 'Project_Expense' THEN amount ELSE 0 END) as project,
        SUM(CASE WHEN expense_category = 'Personal_Expense' THEN amount ELSE 0 END) as personal,
        SUM(amount) as overall
    ")->first()->toArray();

    $totalFundsAdded = $employee->initial_balance +
        $employee->fundAllocations()->sum('amount');

    $totalExpenseUsed = $totals['overall'] ?? 0;
    $remainingBalance = $employee->remaining_balance;

    // NEW: get department and project from request, default null
    $department = $request->department ?? null;
    $project = $request->project ?? null;

    return view('expenses.my-history', compact(
        'employee', 'expenses', 'totals', 'totalFundsAdded', 'totalExpenseUsed', 'remainingBalance', 'department', 'project'
    ));
}

    public function downloadPDF($id)
    {
        $expense = Expense::findOrFail($id);
        $pdf = PDF::loadView('expenses.pdf', compact('expense'));
        return $pdf->download('expense-'.$expense->tracking_number.'.pdf');
    }
    // Show all projects under a department
public function projectsByDepartment($department)
{
    $projects = Expense::where('division_code', $department)
        ->select('project_name', DB::raw('SUM(amount) as total_amount'))
        ->groupBy('project_name')
        ->orderBy('project_name')
        ->get();

    return view('expenses.projects-by-department', compact('projects','department'));
}

public function expensesByProject(Request $request, $department, $project)
{
    $query = Expense::with('employee')
        ->where('division_code', $department)
        ->where('project_name', $project);

    // If date filter is provided, apply it
    if ($request->start_date && $request->end_date) {
        $query->whereBetween('date', [$request->start_date, $request->end_date]);
    }

    $expenses = $query->get()->groupBy('expense_category');

    $totalsQuery = Expense::where('division_code', $department)
        ->where('project_name', $project);

    if ($request->start_date && $request->end_date) {
        $totalsQuery->whereBetween('date', [$request->start_date, $request->end_date]);
    }

    $totals = $totalsQuery->selectRaw("
        SUM(CASE WHEN expense_category = 'Office_Expense' THEN amount ELSE 0 END) as office,
        SUM(CASE WHEN expense_category = 'Project_Expense' THEN amount ELSE 0 END) as project,
        SUM(CASE WHEN expense_category = 'Personal_Expense' THEN amount ELSE 0 END) as personal,
        SUM(amount) as overall
    ")->first()->toArray();

    return view('expenses.by-project', compact('department', 'project', 'expenses', 'totals'));
}



}


