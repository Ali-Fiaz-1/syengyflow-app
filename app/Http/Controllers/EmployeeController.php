<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FundAllocation;  
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Expense;

class EmployeeController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:employee-list')->only(['index', 'show']);
    $this->middleware('permission:employee-create')->only(['create', 'store']);
    $this->middleware('permission:employee-edit')->only(['edit', 'update']);
    $this->middleware('permission:employee-delete')->only(['destroy']);
}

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
           'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training Center',
        ];

        $users = User::all(); //  registered users for team lead dropdown

        return view('employees.create', compact('departments', 'users'));
    }

   public function store(Request $request)
{
   try {
    $request->validate([
        'name'            => 'required|string|max:190',
        'employee_id'     => 'required|string|max:190|unique:employees,employee_id',
        'employee_email'  => 'required|email|max:190',
        'department'      => 'required|in:OES,OTT,AT,OT,OTR',
        'initial_balance' => 'required|numeric|min:0',
        'team_lead_id'    => 'required|exists:users,id',
    ]);

    Employee::create([
        'name'              => $request->name,
        'employee_id'       => $request->employee_id,
        'employee_email'    => $request->employee_email,
        'department'        => $request->department,
        'initial_balance'   => $request->initial_balance,
        'remaining_balance' => $request->initial_balance,
        'team_lead_id'      => $request->team_lead_id,
    ]);

    return '✅ Saved Successfully';
} catch (\Exception $e) {
    dd('💥 ERROR:', $e->getMessage());
}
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
   // Show edit form
public function edit(Employee $employee)
{
    $departments = [
        'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
    ];

    $users = User::all(); // team leads

    return view('employees.edit', compact('employee', 'departments', 'users'));
}

// Update employee (no validation)
public function update(Request $request, Employee $employee)
{
    $employee->update([
        'name'              => $request->name,
        'employee_id'       => $request->employee_id,
        'employee_email'    => $request->employee_email,
        'department'        => $request->department,
        'initial_balance'   => $request->initial_balance,
        'remaining_balance' => $request->remaining_balance ?? $request->initial_balance,
        'team_lead_id'      => $request->team_lead_id,
    ]);

    return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
}


public function destroy(Employee $employee)
{
    $employee->delete();
    return redirect()->route('patty-cash.index')->with('success', 'Employee deleted successfully!');
}



public function editFund(FundAllocation $fund)
{
    $employee = $fund->employee;
    return view('employees.edit_fund', compact('fund', 'employee'));
}

public function updateFund(Request $request, FundAllocation $fund)
{
    // Update fund and adjust remaining balance
    $employee = $fund->employee;

    // Subtract old amount first
    $employee->remaining_balance -= $fund->amount;

    // Update fund
    $fund->update([
        'amount' => $request->amount,
        'note'   => $request->note,
        'before_balance' => $employee->remaining_balance,
        'after_balance'  => $employee->remaining_balance + $request->amount
    ]);

    // Update employee remaining balance
    $employee->remaining_balance += $request->amount;
    $employee->save();

    return redirect()->route('employees.funds.form', $employee)->with('success', 'Fund updated successfully.');
}

public function deleteFund(FundAllocation $fund)
{
    $employee = $fund->employee;

    // Subtract fund amount from employee remaining balance
    $employee->remaining_balance -= $fund->amount;
    $employee->save();

    $fund->delete();

    return redirect()->route('employees.funds.form', $employee)->with('success', 'Fund deleted successfully.');
}

}
