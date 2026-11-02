<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplianceVariance;
use Illuminate\Support\Facades\Auth;

class ComplianceController extends Controller
{
    public function acknowledge(Request $request)
    {
        $request->validate([
            'policy_name' => 'required|string',
            'time_spent_seconds' => 'required|integer',
            'scrolled_percentage' => 'required|integer',
            'status' => 'required|string|in:compliant,variance',
            'variance_reason' => 'nullable|string'
        ]);

        $user = Auth::user();

        $log = ComplianceVariance::create([
            'user_id' => $user->id,
            'policy_name' => $request->policy_name,
            'time_spent_seconds' => $request->time_spent_seconds,
            'scrolled_percentage' => $request->scrolled_percentage,
            'status' => $request->status,
            'variance_reason' => $request->variance_reason,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $log
        ]);
    }
}
