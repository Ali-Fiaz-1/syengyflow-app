<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureEmployeeDetailsCompleted
{
    public function handle($request, Closure $next)
    {
        if (!Auth::user()->employeeDetail) {
            return redirect()->route('employee.details.form')
                ->with('error', 'Please complete your employee details first');
        }
        
        return $next($request);
    }
}