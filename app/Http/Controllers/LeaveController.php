<?php

namespace App\Http\Controllers;
use App\Models\User;

use App\Models\Leave;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeaveSubmissionMail;
use App\Mail\LeaveStatusMail;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
class LeaveController extends Controller
{
public function __construct()
{
    $this->middleware('permission:leave-list')->only(['index', 'leaveDashboard']);
    $this->middleware('permission:leave-create')->only(['create', 'store']);
    $this->middleware('permission:leave-approve')->only(['approve', 'directApprove']);
    $this->middleware('permission:leave-reject')->only(['reject', 'directReject']);
    $this->middleware('permission:leave-balance-view')->only(['leaveBalance', 'myLeaves']);
}

 
    public function create()
    {
        return view('leave.create');
    }
       public function myLeaves(Request $request)
{
    $user = Auth::user();

    // Get all leaves for this user
    $query = Leave::where('employee_email', $user->email);

    // Optional: Filter by year
    if ($request->filled('year')) {
        $year = $request->year;
        $query->whereYear('created_at', $year);
    } else {
        $year = Carbon::now()->year;
        $query->whereYear('created_at', $year);
    }

    $leaves = $query->orderBy('created_at', 'desc')->get();

    // Get leave balance
    $balance = LeaveBalance::firstOrCreate(
        ['employee_email' => $user->email],
        ['total_leaves' => 28, 'used_leaves' => 0, 'remaining_leaves' => 28]
    );

    return view('leave.my_leaves', compact('leaves', 'balance', 'year'));
}
public function leaveDashboard()
{
    // Get all users
    $users = User::orderBy('name')->get();
    return view('leave.dashboard', compact('users'));
}

public function userLeaves($id, Request $request)
{
    $user = User::findOrFail($id);

    // Get leaves for this user
    $query = Leave::where('employee_email', $user->email);

    // Optional: filter by year
    if ($request->filled('year')) {
        $query->whereYear('created_at', $request->year);
        $year = $request->year;
    } else {
        $year = \Carbon\Carbon::now()->year;
        $query->whereYear('created_at', $year);
    }

    $leaves = $query->orderBy('created_at', 'desc')->get();

    // Get leave balance
    $balance = LeaveBalance::firstOrCreate(
        ['employee_email' => $user->email],
        ['total_leaves' => 28, 'used_leaves' => 0, 'remaining_leaves' => 28]
    );

    return view('leave.user_leaves', compact('user', 'leaves', 'balance', 'year'));
}
    public function store(Request $request)
    {
        $request->validate([
            'employee_name' => 'required|string|max:255',
            'employee_email' => 'required|email',
            'department' => 'required|string|max:255',
            'leave_type' => 'required|in:sick,casual,maternity,other',
            'reason' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'total_days' => 'required|integer|min:1',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        // Calculate total days
        $start = \Carbon\Carbon::parse($request->start_date);
        $end = \Carbon\Carbon::parse($request->end_date);
        $totalDays = $request->total_days;

        // Check if attachment is required for more than 1 day
        if ($totalDays > 1 && !$request->hasFile('attachment')) {
            return back()->withErrors(['attachment' => 'Attachment is required for leaves more than 1 day.'])->withInput();
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }

        // --- ML ANOMALY DETECTION ENGINE ---
        $detector = new \App\Services\LeaveAnomalyDetector();
        $historicalLeaves = Leave::all();
        $samples = [];
        
        // Convert existing database leaves to training samples
        foreach ($historicalLeaves as $h) {
            $samples[] = \App\Services\LeaveAnomalyDetector::extractFeaturesFromAttributes(
                $h->start_date->toDateString(),
                $h->end_date->toDateString(),
                $h->total_days,
                $h->employee_email,
                $historicalLeaves
            );
        }
        
        // Add synthetic baseline normal profile to bootstrap training if sample count is small (< 100)
        // This ensures the tree splits have adequate variance of normal vs anomalous range
        $normalCountNeeded = max(0, 80 - count($samples));
        for ($i = 0; $i < $normalCountNeeded; $i++) {
            // normal request profile: mid-week start, 1-3 days, low past month frequency
            $samples[] = [
                'total_days' => (float)rand(1, 3),
                'is_adjacent_to_weekend' => 0.0,
                'start_day_of_week' => (float)rand(3, 4), // Wednesday or Thursday
                'recent_leaves_count_30d' => (float)rand(0, 1),
            ];
        }
        
        // Add some synthetic target anomalous requests to calibrate the tree splits
        for ($i = 0; $i < 20; $i++) {
            // anomalous request profile: long weekend adjacent, high frequency, long duration
            $samples[] = [
                'total_days' => (float)rand(5, 10),
                'is_adjacent_to_weekend' => 1.0,
                'start_day_of_week' => rand(0, 1) ? 1.0 : 5.0, // Monday or Friday
                'recent_leaves_count_30d' => (float)rand(3, 6),
            ];
        }

        $detector->train($samples);
        
        // Evaluate the new incoming request
        $newFeatures = \App\Services\LeaveAnomalyDetector::extractFeaturesFromAttributes(
            $request->start_date,
            $request->end_date,
            $totalDays,
            $request->employee_email,
            $historicalLeaves
        );
        
        $score = $detector->computeAnomalyScore($newFeatures, count($samples));
        $isAnomaly = $score >= 0.65;

        $leave = Leave::create([
            'employee_name' => $request->employee_name,
            'employee_email' => $request->employee_email,
            'department' => $request->department,
            'leave_type' => $request->leave_type,
            'reason' => $request->reason,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'attachment' => $attachmentPath,
            'anomaly_score' => $score,
            'is_anomaly' => $isAnomaly,
        ]);

        // Send email to team lead with approval links
        try {
            Mail::to('itsalifiaz@gmail.com')->send(new LeaveSubmissionMail($leave));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("SMTP Mail failed: " . $e->getMessage());
        }

        return redirect()->route('leave.create')->with('success', 'Leave application submitted successfully! Team lead has been notified.');
    }

    public function index()
    {
        $leaves = Leave::orderBy('created_at', 'desc')->get();
        return view('leave.index', compact('leaves'));
    }

    public function showRejectForm($id)
    {
        $leave = Leave::findOrFail($id);
        return view('leave.reject_form', compact('leave'));
    }

    public function approve($id)
    {
        $leave = Leave::findOrFail($id);
        
        if ($leave->status != 'pending') {
            return redirect()->route('leave.index')->with('error', 'Leave application already processed.');
        }

        // Check leave balance
        $leaveBalance = LeaveBalance::firstOrCreate(
            ['employee_email' => $leave->employee_email],
            ['total_leaves' => 28, 'used_leaves' => 0, 'remaining_leaves' => 28]
        );

        if ($leaveBalance->remaining_leaves < $leave->total_days) {
            return redirect()->route('leave.index')->with('error', 'Insufficient leave balance.');
        }

        $leave->update(['status' => 'approved']);

        // Update leave balance
        $leaveBalance->used_leaves += $leave->total_days;
        $leaveBalance->remaining_leaves = $leaveBalance->total_leaves - $leaveBalance->used_leaves;
        $leaveBalance->save();

        // Send notification to employee
        try {
            Mail::to($leave->employee_email)->send(new LeaveStatusMail($leave, 'approved'));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("SMTP Mail failed: " . $e->getMessage());
        }

        return redirect()->route('leave.index')->with('success', 'Leave approved successfully. Notification sent to employee.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_remarks' => 'required|string'
        ]);

        $leave = Leave::findOrFail($id);
        
        if ($leave->status != 'pending') {
            return redirect()->route('leave.index')->with('error', 'Leave application already processed.');
        }

        $leave->update([
            'status' => 'rejected',
            'admin_remarks' => $request->admin_remarks
        ]);

        // Send notification to employee
        try {
            Mail::to($leave->employee_email)->send(new LeaveStatusMail($leave, 'rejected'));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("SMTP Mail failed: " . $e->getMessage());
        }

        return redirect()->route('leave.index')->with('success', 'Leave rejected successfully. Notification sent to employee.');
    }

    public function leaveBalance($email)
    {
        $balance = LeaveBalance::where('employee_email', $email)->first();
        
        if (!$balance) {
            $balance = LeaveBalance::create([
                'employee_email' => $email,
                'total_leaves' => 28,
                'used_leaves' => 0,
                'remaining_leaves' => 28
            ]);
        }

        return response()->json($balance);
    }

    public function directApprove($id)
    {
        return $this->approve($id);
    }

    public function directReject($id)
    {
        $leave = Leave::findOrFail($id);
        $leave->update([
            'status' => 'rejected',
            'admin_remarks' => 'Rejected via email without remarks'
        ]);

        // Send notification to employee
        try {
            Mail::to($leave->employee_email)->send(new LeaveStatusMail($leave, 'rejected'));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("SMTP Mail failed: " . $e->getMessage());
        }

        return redirect()->route('leave.index')->with('success', 'Leave rejected successfully. Notification sent to employee.');
    }
}