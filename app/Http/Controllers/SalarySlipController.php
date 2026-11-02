<?php
namespace App\Http\Controllers;

use App\Models\SalarySlip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; 


class SalarySlipController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:slip-list')->only(['index', 'show', 'userSlips']);
    $this->middleware('permission:slip-create')->only(['create', 'store']);
    $this->middleware('permission:slip-edit')->only(['edit', 'update']);
    $this->middleware('permission:slip-delete')->only(['destroy']);
    $this->middleware('permission:slip-view-pdf')->only(['downloadPDF']);
    $this->middleware('permission:allUsers')->only(['allUsers']);
}

    public function index()
    {
        $salarySlips = SalarySlip::where('user_id', Auth::id())->get();
        return view('salary_slips.index', compact('salarySlips'));
    }

    public function create()
    {
        $users = User::all();
        return view('create', compact('users'));
    }
    
      public function make()
    {
        return view('salary_slips.make');
    }
    public function store(Request $request)
{
    $data = $request->validate([
    'user_id' => 'required|exists:users,id',
    'month' => 'required',
    'employee_id' => 'required',
    'employee_name' => 'required|string',
    'division' => 'nullable|string',
    'department' => 'nullable|string',
    'basic_salary' => 'required|numeric',
    'attendance_percentage' => 'nullable|numeric',
    'house_rent_allowance' => 'nullable|numeric',
    'transport_allowance' => 'nullable|numeric',
    'conveyance_allowance' => 'nullable|numeric',
    'mobile_allowance' => 'nullable|numeric',
    'sales_allowance' => 'nullable|numeric',
    'other_allowance' => 'nullable|numeric',
    'advance_payment_deduction' => 'nullable|numeric',
    'salary_deduction' => 'nullable|numeric',
    'medical_reimbursement' => 'nullable|numeric',
    'food_reimbursement' => 'nullable|numeric',
    'telephone_reimbursement' => 'nullable|numeric',
    'other_reimbursement' => 'nullable|numeric',
    'total_allowances' => 'nullable|numeric',
    'total_deductions' => 'nullable|numeric',
    'total_reimbursements' => 'nullable|numeric',
    'gross_salary' => 'nullable|numeric',
    'net_salary' => 'nullable|numeric',
]);

    // Calculate totals
    $total_allowances = $data['house_rent_allowance'] + $data['transport_allowance'] +
                        $data['conveyance_allowance'] + $data['mobile_allowance'] +
                        $data['sales_allowance'] + $data['other_allowance'];

    $total_deductions = $data['advance_payment_deduction'] + $data['salary_deduction'];

    $total_reimbursements = $data['medical_reimbursement'] + $data['food_reimbursement'] +
                            $data['telephone_reimbursement'] + $data['other_reimbursement'];

    $gross_salary = $data['basic_salary'] + $total_allowances;
    $net_salary = $gross_salary - $total_deductions + $total_reimbursements;

    // Add calculated fields
    $data['total_allowances'] = $total_allowances;
    $data['total_deductions'] = $total_deductions;
    $data['total_reimbursements'] = $total_reimbursements;
    $data['gross_salary'] = $gross_salary;
    $data['net_salary'] = $net_salary;

    SalarySlip::create($data);

    return redirect()->route('salary-slips.index')->with('success', 'Salary slip generated successfully.');
}

public function show(SalarySlip $salarySlip)
{
   
    return view('salary_slips.show', compact('salarySlip'));
}


    public function edit(SalarySlip $salarySlip)
    {
      

        $users = User::all();
        return view('salary_slips.edit', compact('salarySlip', 'users'));
    }

    public function update(Request $request, SalarySlip $salarySlip)
    {
        

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'month' => 'required|date_format:Y-m',
            'employee_name' => 'required|string',
            'employee_id' => 'required|string',
            'designation' => 'required|string',
            'department' => 'required|string',
            'basic_salary' => 'required|numeric|min:0',
            'house_rent_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'conveyance_allowance' => 'nullable|numeric|min:0',
            'mobile_allowance' => 'nullable|numeric|min:0',
            'sales_allowance' => 'nullable|numeric|min:0',
            'other_allowance' => 'nullable|numeric|min:0',
            'late_attendance_fine' => 'nullable|numeric|min:0',
            'extra_leave_fine' => 'nullable|numeric|min:0',
            'advance_payment_deduction' => 'nullable|numeric|min:0',
            'medical_reimbursement' => 'nullable|numeric|min:0',
            'food_reimbursement' => 'nullable|numeric|min:0',
            'telephone_reimbursement' => 'nullable|numeric|min:0',
            'other_reimbursement' => 'nullable|numeric|min:0',
        ]);

        // Calculate totals
        $data['total_allowances'] = 
            ($data['house_rent_allowance'] ?? 0) +
            ($data['transport_allowance'] ?? 0) +
            ($data['conveyance_allowance'] ?? 0) +
            ($data['mobile_allowance'] ?? 0) +
            ($data['sales_allowance'] ?? 0) +
            ($data['other_allowance'] ?? 0);

        $data['total_deductions'] = 
            ($data['late_attendance_fine'] ?? 0) +
            ($data['extra_leave_fine'] ?? 0) +
            ($data['advance_payment_deduction'] ?? 0);

        $data['total_reimbursements'] = 
            ($data['medical_reimbursement'] ?? 0) +
            ($data['food_reimbursement'] ?? 0) +
            ($data['telephone_reimbursement'] ?? 0) +
            ($data['other_reimbursement'] ?? 0);

        $data['gross_salary'] = $data['basic_salary'] + $data['total_allowances'];
        $data['net_salary'] = $data['gross_salary'] - $data['total_deductions'] + $data['total_reimbursements'];

        $salarySlip->update($data);

        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('salary-slips.user', ['user' => $salarySlip->user_id])
                ->with('success', 'Salary slip updated successfully!');
        }

        return redirect()->route('salary-slips.index')
            ->with('success', 'Salary slip updated successfully!');
    }

    public function destroy(SalarySlip $salarySlip)
    {
        $userId = $salarySlip->user_id; // Save the user ID before deleting
        $salarySlip->delete();

        return redirect()->route('salary-slips.user', ['user' => $userId])
                         ->with('success', 'Salary slip deleted!');
    }

   public function allUsers()
{
    // Get all users including soft-deleted ones
    $users = User::withTrashed()->get();

    return view('salary_slips.users', compact('users'));
}


   public function userSlips($id)
{
    // Get user including soft-deleted one
    $user = User::withTrashed()->findOrFail($id);

    // Get related salary slips (active or all)
    $salarySlips = $user->salarySlips ?? collect();

    return view('salary_slips.user_slips', compact('user', 'salarySlips'));
}
    public function downloadPDF($id)
{
    $salarySlip = SalarySlip::findOrFail($id);
    
    // Convert amount to words (you'll need to implement this function)
    $salaryInWords = $this->numberToWords($salarySlip->net_salary);
    
    $pdf = PDF::loadView('salary-slips.pdf', compact('salarySlip', 'salaryInWords'));
    $pdf->setPaper('A4', 'portrait');
    
    $fileName = 'Salary_Slip_' . str_replace(' ', '_', $salarySlip->employee_name ?? $salarySlip->user->name) . 
                '_' . date('F_Y', strtotime($salarySlip->month)) . '.pdf';
                
    return $pdf->download($fileName);
}

// Helper function to convert numbers to words
private function numberToWords($number)
{
    // Implement your number to words conversion logic here
    // You can use a package like "kwn/number-to-words" or implement your own
    return "Amount in words"; // Placeholder
}

public function adminShow(SalarySlip $salarySlip)
{
    $salarySlips = SalarySlip::all(); // sab record admin ke liye
    return view('salary_slips.adminshow', compact('salarySlip', 'salarySlips'));
}
}