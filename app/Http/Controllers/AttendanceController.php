<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSummary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:attendance-list')->only(['index', 'show']);
    $this->middleware('permission:attendance-create')->only(['create', 'store']);
    $this->middleware('permission:attendance-edit')->only(['edit', 'update']);
    $this->middleware('permission:attendance-delete')->only(['destroy']);
    $this->middleware('permission:attendance-view-own')->only(['myAttendance']);
}

   public function index(Request $request)
{
    $query = AttendanceSummary::with(['user', 'createdBy']);

    // 🔍 Filter by user
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    // 🔍 Filter by specific date
    if ($request->filled('attendance_date')) {
        $query->whereDate('attendance_date', $request->attendance_date);
    }

    // 🔍 Filter by month and year (using new fields)
    if ($request->filled('month')) {
        // Month can be a string like "November" or "11"
        $monthValue = $request->month;

        if (is_numeric($monthValue)) {
            $query->whereMonth('attendance_date', $monthValue);
        } else {
            $query->where('month', ucfirst(strtolower($monthValue)));
        }
    }

    if ($request->filled('year')) {
        $query->where('year', $request->year);
    }

    // 🔹 Fetch paginated results
    $attendances = $query->orderByDesc('attendance_date')->paginate(10);

    // 🔹 Get all users for filter dropdown
    $users = User::select('id', 'name', 'email')->get();

    return view('attendances.index', compact('attendances', 'users'));
}


    // Show form
    public function create() {
        $users = User::all();
        return view('attendances.create', compact('users'));
    }
public function store(Request $request)
{
    // ✅ Validate input
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'total_working_days' => 'required|numeric|min:1',
        'on_time_days' => 'required|numeric|min:0',
        'late_less_15' => 'nullable|numeric|min:0',
        'late_more_15' => 'nullable|numeric|min:0',
        'absent_days' => 'nullable|numeric|min:0',
        'attendance_date' => 'nullable|date', // optional manual date
        'checkin_logs' => 'nullable|string',
        'deduction_remarks' => 'nullable|string',
    ]);

    // ✅ Get user
    $user = \App\Models\User::find($request->user_id);

    // ✅ Create new attendance record
    $attendance = new \App\Models\AttendanceSummary();
    $attendance->user_id = $user->id;
    $attendance->created_by = auth()->id();

    // 🔹 Auto-fill employee details
    $attendance->employee_id = $user->employee_id ?? null;
    $attendance->employee_name = $user->name ?? null;
    $attendance->division = $user->division ?? null;
    $attendance->department = $user->department ?? null;
    $attendance->basic_salary = $user->basic_salary ?? 0;

    // 📅 Auto-fill date, month, year
    $attendance->attendance_date = $request->attendance_date ?? now()->toDateString();
    $attendance->month = date('F', strtotime($attendance->attendance_date)); // e.g. November
    $attendance->year = date('Y', strtotime($attendance->attendance_date));  // e.g. 2025

    // 🔹 Attendance data
    $attendance->total_working_days = $request->total_working_days;
    $attendance->on_time_days = $request->on_time_days;
    $attendance->late_less_15 = $request->late_less_15 ?? 0;
    $attendance->late_more_15 = $request->late_more_15 ?? 0;
    $attendance->absent_days = $request->absent_days ?? 0;

    // 💰 Salary calculations
    $attendance->total_salary = $attendance->basic_salary;

    $dailyRate = $attendance->total_working_days > 0
        ? $attendance->basic_salary / $attendance->total_working_days
        : 0;

    $absentDeductionAmount = $dailyRate * $attendance->absent_days;
    $extraLatePenaltyDays = floor($attendance->late_more_15 / 2);
    $extraLatePenaltyAmount = $extraLatePenaltyDays * $dailyRate;

    $totalDeductionAmount = $absentDeductionAmount + $extraLatePenaltyAmount;
    $finalSalaryAfterAll = $attendance->basic_salary - $totalDeductionAmount;

    $attendancePercentage = $attendance->total_working_days > 0
        ? round(($attendance->on_time_days / $attendance->total_working_days) * 100, 2)
        : 0;

    // 🔹 Save calculations
    $attendance->salary_deduction = $totalDeductionAmount;
    $attendance->final_salary = $finalSalaryAfterAll;
    $attendance->attendance_percentage = $attendancePercentage;
    $attendance->checkin_logs = $request->checkin_logs;
    $attendance->deduction_remarks = $request->deduction_remarks;

    $attendance->save();

    // ✅ Redirect
    return redirect()->route('attendances.index')
        ->with('success', 'Attendance record saved successfully with date, month, and year included.');
}


public function getAttendance($id)
{
    // Get latest attendance record for the user
    $attendance = \App\Models\AttendanceSummary::where('user_id', $id)->latest()->first();

    // If attendance not found, return error
    if (!$attendance) {
        return response()->json(['error' => 'No attendance record found for this user'], 404);
    }

    // Return all the relevant fields as JSON
    return response()->json([
        'employee_id' => $attendance->employee_id,
        'employee_name' => $attendance->employee_name,
        'division' => $attendance->division,
        'department' => $attendance->department,
        'basic_salary' => $attendance->basic_salary,
        'total_working_days' => $attendance->total_working_days,
        'on_time_days' => $attendance->on_time_days,
        'late_less_15' => $attendance->late_less_15,
        'late_more_15' => $attendance->late_more_15,
        'absent_days' => $attendance->absent_days,
        'salary_deduction' => $attendance->salary_deduction,
        'final_salary' => $attendance->final_salary,
        'attendance_percentage' => $attendance->attendance_percentage,
    ]);
}



// app/Http/Controllers/AttendanceController.php

public function myAttendance()
{
    // 1. Fetch the latest attendance record (as shown in your query trace)
    $attendance = AttendanceSummary::where('user_id', auth()->id())
                              ->orderByDesc('created_at')
                              ->first();

    // Check if attendance data exists
    if (!$attendance) {
        // Handle case where no attendance record is found, e.g., redirect or show error
        return redirect()->back()->with('error', 'No attendance record found for the current period.');
    }

    // --- SALARY AND DEDUCTION CALCULATIONS ---

    // Calculate Daily Rate to determine deductions
    $dailyRate = $attendance->total_working_days > 0 
                 ? $attendance->total_salary / $attendance->total_working_days 
                 : 0;

    // 2. Calculate the missing variable: $absentDeductionAmount
    $absentDeductionAmount = $dailyRate * $attendance->absent_days;

    // 3. Ensure other variables used in the view are also calculated/defined

    // a. For Late Penalty (Placeholder logic - adjust to your business rules)
    $extraLatePenaltyDays = floor($attendance->late_more_15 / 2); // Example: 1 day penalty for every 3 late >15min
    $extraLatePenaltyAmount = $extraLatePenaltyDays * $dailyRate;

    // b. Calculate Total Deduction
    $totalDeductionAmount = $absentDeductionAmount + $extraLatePenaltyAmount;
    
    // c. Calculate Final Salary
    $finalSalaryAfterAll = $attendance->total_salary - $totalDeductionAmount;


    // 4. Pass ALL variables to the view
    return view('attendances.my_attendance', compact(
        'attendance',
        'absentDeductionAmount',    // <-- THIS IS THE FIX
        'extraLatePenaltyDays',     // <-- Make sure this is defined
        'extraLatePenaltyAmount',   // <-- Make sure this is defined
        'totalDeductionAmount',     // <-- Make sure this is defined
        'finalSalaryAfterAll'       // <-- Make sure this is defined
    ));
}
    public function edit($id)
{
    $attendance = AttendanceSummary::findOrFail($id);
    $users = User::all();

    return view('attendances.edit', compact('attendance', 'users'));
}

public function update(Request $request, $id)
{
    $attendance = AttendanceSummary::findOrFail($id);

    $request->validate([
        'total_working_days' => 'required|integer|min:1',
        'on_time_days' => 'required|integer|min:0',
        'late_less_15' => 'required|integer|min:0',
        'late_more_15' => 'required|integer|min:0',
        'absent_days' => 'required|integer|min:0',
        'total_salary' => 'required|numeric|min:0',
        'checkin_logs' => 'nullable|string',
        'deduction_remarks' => 'nullable|string',
    ]);

    $effectiveAbsent = $request->absent_days + ($request->late_more_15 / 2);

    $salaryPerDay = $request->total_salary / $request->total_working_days;
    $salaryDeduction = $salaryPerDay * $effectiveAbsent;
    $finalSalary = $request->total_salary - $salaryDeduction;
    $attendancePercentage = (($request->total_working_days - $effectiveAbsent) / $request->total_working_days) * 100;

    $attendance->update([
        'total_working_days' => $request->total_working_days,
        'on_time_days' => $request->on_time_days,
        'late_less_15' => $request->late_less_15,
        'late_more_15' => $request->late_more_15,
        'absent_days' => $request->absent_days,
        'checkin_logs' => $request->checkin_logs,
        'deduction_remarks' => $request->deduction_remarks,
        'leave_count' => 0,
        'total_salary' => $request->total_salary,
        'salary_deduction' => round($salaryDeduction, 2),
        'final_salary' => round($finalSalary, 2),
        'attendance_percentage' => round($attendancePercentage, 2),
    ]);

    return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully!');
}


public function destroy($id)
{
    $attendance = AttendanceSummary::findOrFail($id);
    $attendance->delete();

    return redirect()->route('attendances.index')->with('success', 'Attendance record deleted successfully.');
}

/**
 * Scans message intents sent from our chatbot view.
 */
public function processChatIntent(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:1000',
    ]);

    $message = $request->input('message');
    $lower = strtolower($message);

    if (str_contains($lower, 'clock out') || str_contains($lower, 'check out')) {
        return response()->json([
            'trigger_camera' => true,
            'action_type' => 'check_out'
        ]);
    }

    if (str_contains($lower, 'clock in') || str_contains($lower, 'check in') || str_contains($lower, 'attendance')) {
        return response()->json([
            'trigger_camera' => true,
            'action_type' => 'check_in'
        ]);
    }

    // Delegate to existing AI chatbot logic
    return app(AIFormController::class)->chatbotMessage($request);
}

/**
 * Verify biometric snapshot and record daily attendance.
 */
public function verifyBiometrics(Request $request)
{
    $request->validate([
        'image' => 'required|string',
        'type' => 'required|string|in:check_in,check_out',
    ]);

    $user = Auth::user();
    if (!$user) {
        return response()->json(['success' => false, 'error' => 'Unauthorized.'], 401);
    }

    if (empty($user->face_embedding)) {
        return response()->json([
            'success' => false,
            'error' => 'No registered face profile found. Please register your face first.'
        ], 400);
    }

    try {
        // Send internal post to Python FastAPI microservice
        $response = Http::timeout(10)->post('http://127.0.0.1:8001/api/ai/verify-face', [
            'image' => $request->input('image'),
            'existing_embeddings' => $user->face_embedding
        ]);

        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'error' => 'Face recognition service error or connection failure.'
            ], 400);
        }

        $result = $response->json();

        if (empty($result['matched'])) {
            return response()->json([
                'success' => false,
                'error' => 'Face verification failed. Face does not match the registered profile.'
            ], 400);
        }

        // Face verified successfully. Record attendance.
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        // Get or create today's daily attendance record
        $attendance = Attendance::firstOrNew([
            'user_id' => $user->id,
            'date' => $today
        ]);

        $type = $request->input('type');

        if ($type === 'check_in') {
            $attendance->check_in_time = $now->toTimeString();
            $attendance->verification_mode = 'face_recognition';

            // Cut-off limit check at 09:05:00 AM
            $cutoff = Carbon::today()->setTime(9, 5, 0);
            if ($now->greaterThan($cutoff)) {
                $attendance->status = 'late';
                $attendance->late_remarks = 'Late check-in at ' . $now->format('h:i A');
            } else {
                $attendance->status = 'present';
                $attendance->late_remarks = null;
            }
        } elseif ($type === 'check_out') {
            $attendance->check_out_time = $now->toTimeString();
            $attendance->verification_mode = 'face_recognition';
            
            // Default status to present if not set
            if (empty($attendance->status)) {
                $attendance->status = 'present';
            }
        }

        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Attendance processed successfully.'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'An error occurred during verification: ' . $e->getMessage()
        ], 400);
    }
}

/**
 * Admin dashboard displaying daily logs of all users and AI-managed salary deductions.
 */
public function dashboardDaily(Request $request)
{
    $users = User::all();
    
    // Filter parameters
    $userId = $request->input('user_id');
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');
    $month = $request->input('month') ?? Carbon::now()->format('Y-m');
    
    $parsedMonth = Carbon::parse($month);
    $targetMonth = $parsedMonth->month;
    $targetYear = $parsedMonth->year;
    
    // Daily Logs Query
    $logsQuery = Attendance::with('user');
    
    if ($userId) {
        $logsQuery->where('user_id', $userId);
    }
    if ($startDate) {
        $logsQuery->whereDate('date', '>=', $startDate);
    }
    if ($endDate) {
        $logsQuery->whereDate('date', '<=', $endDate);
    }
    
    $dailyLogs = $logsQuery->orderBy('date', 'desc')
                           ->orderBy('check_in_time', 'desc')
                           ->paginate(15);
                           
    // AI Salary Management calculations for all users
    $salaryReports = [];
    foreach ($users as $u) {
        $basicSalary = $u->basic_salary ?: 0;
        
        // 1. Count absences in daily attendances for selected month
        $absencesCount = Attendance::where('user_id', $u->id)
            ->whereMonth('date', $targetMonth)
            ->whereYear('date', $targetYear)
            ->where('status', 'absent')
            ->count();
            
        // 2. Count approved leaves from leaves table for selected month
        $leavesCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('leaves')) {
            $approvedLeaves = \App\Models\Leave::where('employee_email', $u->email)
                ->where('status', 'approved')
                ->where(function($q) use ($targetMonth, $targetYear) {
                    $q->whereMonth('start_date', $targetMonth)->whereYear('start_date', $targetYear);
                })
                ->get();
                
            foreach ($approvedLeaves as $leave) {
                $leavesCount += $leave->total_days ?? 1;
            }
        }
        
        $totalLeaves = $leavesCount + $absencesCount;
        $paidLeavesAllowed = 2;
        $deductedLeaves = max(0, $totalLeaves - $paidLeavesAllowed);
        
        // 3. Count late arrivals
        $lateCount = Attendance::where('user_id', $u->id)
            ->whereMonth('date', $targetMonth)
            ->whereYear('date', $targetYear)
            ->where('status', 'late')
            ->count();
            
        // Policy: 3 late arrivals = 1 day salary deduction
        $lateDeductionDays = floor($lateCount / 3);
        
        // Daily rate calculation (standard 30 days)
        $dailyRate = $basicSalary / 30;
        
        // Compute deductions
        $leaveDeductionAmount = $deductedLeaves * $dailyRate;
        $lateDeductionAmount = $lateDeductionDays * $dailyRate;
        
        $totalDeductions = $leaveDeductionAmount + $lateDeductionAmount;
        $netSalary = max(0, $basicSalary - $totalDeductions);
        
        $salaryReports[] = [
            'user' => $u,
            'basic_salary' => $basicSalary,
            'absences' => $absencesCount,
            'approved_leaves' => $leavesCount,
            'total_leaves' => $totalLeaves,
            'deducted_leaves' => $deductedLeaves,
            'late_arrivals' => $lateCount,
            'late_deduction_days' => $lateDeductionDays,
            'total_deductions' => round($totalDeductions, 2),
            'net_salary' => round($netSalary, 2)
        ];
    }
    
    return view('attendance.dashboard_daily', compact('dailyLogs', 'users', 'salaryReports', 'month', 'userId', 'startDate', 'endDate'));
}
}
