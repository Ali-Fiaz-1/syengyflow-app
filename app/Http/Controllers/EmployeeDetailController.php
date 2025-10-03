<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EmployeeDetailController extends Controller
{
    public function showForm()
    {
        // Check if user already submitted details
        if (Auth::user()->employeeDetail) {
            return redirect()->route('employee.details.view');
        }
        
        return view('employee.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'employee_image' => 'required|image|max:2048',
            'cnic_front' => 'required|image|max:2048',
            'cnic_back' => 'required|image|max:2048',
            'cell_number' => 'required|string|max:20',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_relation' => 'required|string|max:255',
            'emergency_cnic_front' => 'required|image|max:2048',
            'emergency_cnic_back' => 'required|image|max:2048',
            'emergency_cell_number' => 'required|string|max:20',
            'bank_name' => 'required|string|max:255',
            'account_title' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'iban' => 'required|string|max:255',
        ]);

        // Store images
        $employeeImagePath = $request->file('employee_image')->store('employee_images', 'public');
        $cnicFrontPath = $request->file('cnic_front')->store('cnic_images', 'public');
        $cnicBackPath = $request->file('cnic_back')->store('cnic_images', 'public');
        $emergencyCnicFrontPath = $request->file('emergency_cnic_front')->store('emergency_cnic_images', 'public');
        $emergencyCnicBackPath = $request->file('emergency_cnic_back')->store('emergency_cnic_images', 'public');

        // Create employee details
        Auth::user()->employeeDetail()->create([
            'employee_name' => $request->employee_name,
            'department' => $request->department,
            'employee_image_path' => $employeeImagePath,
            'cnic_front_path' => $cnicFrontPath,
            'cnic_back_path' => $cnicBackPath,
            'cell_number' => $request->cell_number,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_relation' => $request->emergency_relation,
            'emergency_cnic_front_path' => $emergencyCnicFrontPath,
            'emergency_cnic_back_path' => $emergencyCnicBackPath,
            'emergency_cell_number' => $request->emergency_cell_number,
            'bank_name' => $request->bank_name,
            'account_title' => $request->account_title,
            'account_number' => $request->account_number,
            'iban' => $request->iban,
        ]);

       return redirect()->route('home')->with('success', 'Your details have been submitted successfully!');

    }

    public function viewDetails(Request $request)
{
    $employeeId = $request->query('employee_id');
    
    if ($employeeId) {
        // Viewing another employee's details
        $employeeDetail = EmployeeDetail::findOrFail($employeeId);
    } else {
        // Viewing own details
        $employeeDetail = Auth::user()->employeeDetail;
        
        if (!$employeeDetail) {
            return redirect()->route('employee.details.form');
        }
    }
    
    return view('employee.view', compact('employeeDetail'));
}
    public function index()
{
    $employees = EmployeeDetail::with('user')->get();
    return view('employee.index', compact('employees'));
}

public function edit(EmployeeDetail $employee)
{
    return view('employee.edit', compact('employee'));
}

public function update(Request $request, EmployeeDetail $employee)
{
    $request->validate([
        'employee_name' => 'required|string|max:255',
        'department' => 'required|string|max:255',
        'cell_number' => 'required|string|max:20',
        'emergency_contact_name' => 'required|string|max:255',
        'emergency_relation' => 'required|string|max:255',
        'emergency_cell_number' => 'required|string|max:20',
        'bank_name' => 'required|string|max:255',
        'account_title' => 'required|string|max:255',
        'account_number' => 'required|string|max:255',
        'iban' => 'required|string|max:255',
    ]);

    // Update basic fields
    $employee->update($request->only([
        'employee_name', 'department', 'cell_number',
        'emergency_contact_name', 'emergency_relation', 'emergency_cell_number',
        'bank_name', 'account_title', 'account_number', 'iban'
    ]));

    // Handle file updates
    $this->updateFile($request, 'employee_image', $employee, 'employee_image_path', 'employee_images');
    $this->updateFile($request, 'cnic_front', $employee, 'cnic_front_path', 'cnic_images');
    $this->updateFile($request, 'cnic_back', $employee, 'cnic_back_path', 'cnic_images');
    $this->updateFile($request, 'emergency_cnic_front', $employee, 'emergency_cnic_front_path', 'emergency_cnic_images');
    $this->updateFile($request, 'emergency_cnic_back', $employee, 'emergency_cnic_back_path', 'emergency_cnic_images');

    return redirect()->route('employees.index')->with('success', 'Employee details updated successfully!');
}

private function updateFile($request, $fileField, $employee, $pathField, $storageFolder)
{
    if ($request->hasFile($fileField)) {
        // Delete old file if exists
        if ($employee->$pathField) {
            Storage::disk('public')->delete($employee->$pathField);
        }
        // Store new file
        $employee->$pathField = $request->file($fileField)->store($storageFolder, 'public');
        $employee->save();
    }
}

public function dashboard()
{
    // Check if employee details exist
    if (!Auth::user()->employeeDetail) {
        return redirect()->route('employee.details.form')
            ->with('info', 'Please complete your employee details first');
    }
    
    // You can pass data if needed later
    return view('employee.dashboard');
}

}