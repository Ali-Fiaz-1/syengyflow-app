<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends guests to the login page for every web route except the ones
 * listed below. Many routes in routes/web.php sit outside an
 * auth group, so this is the safety net that keeps HR, payroll and
 * finance pages private.
 */
class RequireLogin
{
    /**
     * Paths guests may open. Uses Request::is() patterns.
     * Keep this list short: login pages, and the approve/reject links
     * that are emailed to managers.
     */
    protected array $public = [
        // Login, registration, password reset (Auth::routes)
        'login', 'logout', 'register', 'password/*', 'email/*',
        // Static/public pages
        'locked', 'logo', 'up',
        // Approve/reject links sent by email
        'task-approval/*',
        'invoices/*/approve',
        'invoices/*/reject',
        'purchase-orders/*/approve',
        'purchase-orders/*/reject',
        'expenses/approve/*',
        'expenses/reject/*',
        'expense/history/*',
        'leave/*/direct-approve',
        'leave/*/direct-reject',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() || $request->is(...$this->public)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return redirect()->guest(route('login'));
    }
}
