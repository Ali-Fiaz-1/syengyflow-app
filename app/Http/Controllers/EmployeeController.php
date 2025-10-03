<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FundAllocation;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Expense;
class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('department')
            ->get()
            ->groupBy('department');

        return view('employees.index', compact('employees'));
    }

public function byDepartment($department)
{
    $employees = Employee::where('department', $department)->get();

    return view('employees.by-department', compact('employees', 'department'));
}
    public function create()
    {
        $departments = [
            'OES' => 'Ocentra Engineering Service',
            'OG'  => 'Ocentra Group',
            'AT'  => 'Abdullah Traders',
            'OT'  => 'Ocentra Technologies',
            'OTR' => 'Ocentra Training'
        ];

        $users = User::all(); // ✅ all registered users for team lead dropdown

        return view('employees.create', compact('departments', 'users'));
    }

   public function store(Request $request)
{
    $request->validate([
        'name'            => 'required|string|max:190',
        'employee_id'     => 'required|string|max:190|unique:employees,employee_id',
        'employee_email'  => 'required|email|max:190',   // <-- validate email
        'department'      => 'required|in:OES,OG,AT,OT,OTR',
        'initial_balance' => 'required|numeric|min:0',
        'team_lead_id'    => 'required|exists:users,id',
    ]);

    Employee::create([
        'name'              => $request->name,
        'employee_id'       => $request->employee_id,
        'employee_email'    => $request->employee_email,   // <-- save to DB
        'department'        => $request->department,
        'initial_balance'   => $request->initial_balance,
        'remaining_balance' => $request->initial_balance,
        'team_lead_id'      => $request->team_lead_id,
    ]);

    return redirect()->route('employees.index')
        ->with('success', 'Employee created successfully.');
}

    public function addFundsForm(Employee $employee)
    {
        $funds = $employee->fundAllocations()->latest()->get();
        return view('employees.add_funds', compact('employee','funds'));
    }

    public function addFunds(Request $request, Employee $employee)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'note'   => 'nullable|string|max:500'
        ]);

        $before = $employee->remaining_balance;
        $after  = $before + $request->amount;

        FundAllocation::create([
            'employee_id'    => $employee->id,
            'amount'         => $request->amount,
            'before_balance' => $before,
            'after_balance'  => $after,
            'note'           => $request->note
        ]);

        $employee->remaining_balance = $after;
        $employee->save();

        return redirect()->route('employees.funds.form', $employee)
            ->with('success', 'Funds added. Remaining updated.');
    }
}
