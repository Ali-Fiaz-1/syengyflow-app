<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPolicy
{
    public function handle(Request $request, Closure $next)
    {
        // Agar user logged in nahi hai aur policy accept nahi ki
        if (!$request->session()->has('policy_accepted')) {
            return redirect()->route('policy');
        }

        return $next($request);
    }
}
