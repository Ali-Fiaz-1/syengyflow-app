<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckLockedStatus
{
    /**
     * Handle an incoming request.
     * If the authenticated user's account is locked, log them out and redirect to /locked.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->is_locked) {
            $lockReason = Auth::user()->lock_reason ?? 'Security anomaly detected';
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('account.locked')->with('lock_reason', $lockReason);
        }

        return $next($request);
    }
}
