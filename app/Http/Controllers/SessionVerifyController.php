<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class SessionVerifyController extends Controller
{
public function show(Request $request)
{
    $redirect = $request->query('redirect', url('/')); 
    $departments = ['OES','OG','AT','OT','OTR'];

    return view('verify', compact('redirect', 'departments'));
}

public function verify(Request $request)
{
    $request->validate([
        'name'        => 'required',
        'employee_id' => 'required',
        'department'  => 'required|in:OES,OG,AT,OT,OTR',
        'redirect'    => 'nullable|url',
    ]);

    $employee = Employee::where('name', $request->name)
        ->where('employee_id', $request->employee_id)
        ->where('department', $request->department)
        ->first();

    if (!$employee) {
        return back()->withErrors(['verify' => 'Verification failed.'])->withInput();
    }

    session([
        'verified_employee_id' => $employee->id,
        'verified_department'  => $employee->department,
    ]);

    // redirect to the intended page (Expense or Invoice)
    return redirect($request->redirect ?? url('/'))->with('success', 'Verified.');
}


    public function logoutVerification()
    {
        session()->forget(['verified_employee_id','verified_department']);
        return redirect()->route('verify.form')->with('success', 'Verification cleared.');
    }

    // ✅ Extra method to decide redirect
    public function redirectAfterVerify()
    {
        // Default invoice pe bhej do (ya expenses)
        return redirect()->route('invoices.index');
        // return redirect()->route('expenses.index');
    }
}
