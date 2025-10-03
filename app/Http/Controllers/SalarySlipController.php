<?php
namespace App\Http\Controllers;

use App\Models\SalarySlip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; 


class SalarySlipController extends Controller
{
    public function index()
    {
        $salarySlips = SalarySlip::where('user_id', Auth::id())->get();
        return view('salary_slips.index', compact('salarySlips'));
    }

    public function create()
    {
        $users = User::all();
        return view('salary_slips.create', compact('users'));
    }

    public function store(Request $request)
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

        SalarySlip::create($data);

        return redirect()->route('salary-slips.index')->with('success', 'Salary slip created successfully!');
    }

    public function show(SalarySlip $salarySlip)
    {
        if (Auth::id() !== $salarySlip->user_id && !Auth::user()->hasRole('admin')) {
            abort(403);
        }
        return view('salary_slips.show', compact('salarySlip'));
    }

    public function edit(SalarySlip $salarySlip)
    {
        if (Auth::id() !== $salarySlip->user_id && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $users = User::all();
        return view('salary_slips.edit', compact('salarySlip', 'users'));
    }

    public function update(Request $request, SalarySlip $salarySlip)
    {
        if (Auth::id() !== $salarySlip->user_id && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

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
        $users = User::all();
        return view('salary_slips.users', compact('users'));
    }

    public function userSlips(User $user)
    {
        $salarySlips = $user->salarySlips;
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