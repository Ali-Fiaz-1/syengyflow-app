<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class SessionVerifyController extends Controller
{
public function show(Request $request)
{
    $redirect = $request->query('redirect', url('/')); 
    $departments = ['OES','OTT','AT','OT','OTR'];

    return view('verify', compact('redirect', 'departments'));
}

public function verify(Request $request)
{
    $request->validate([
        'name'        => 'required',
        'employee_id' => 'required',
        // OTR is the department code used in the form and routes; OTC kept for older records.
        'department'  => 'required|in:OES,OTT,AT,OT,OTR,OTC',
        'redirect'    => 'nullable|url',
    ]);

    // Only allow redirects back into this site.
    $redirect = $request->redirect;
    if (!$redirect || parse_url($redirect, PHP_URL_HOST) !== $request->getHost()) {
        $redirect = url('/');
    }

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
    return redirect($redirect)->with('success', 'Verified.');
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
