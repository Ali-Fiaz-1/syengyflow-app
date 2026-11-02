<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Leave;
use App\Models\LeaveBalance;
use App\Models\SalarySlip;
use App\Models\SalesmanTask;

class EmployeeDetailController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:employee-list')->only(['index', 'show']);
    $this->middleware('permission:employee-create')->only(['create', 'store']);
    $this->middleware('permission:employee-edit')->only(['edit', 'update']);
    $this->middleware('permission:employee-delete')->only(['destroy']);
    $this->middleware('permission:employee-details-view')->only(['viewDetails', 'showForm']);
    $this->middleware('permission:employee-details-edit')->only(['edit', 'update']);
    $this->middleware('permission:employee-image-edit')->only(['update']);
}

    public function oesEmployees()
{
    $employees = \App\Models\EmployeeDetail::where('department', 'OES')->get();
    return view('employee.departments.oes', compact('employees'));
}

public function ottEmployees()
{
    $employees = \App\Models\EmployeeDetail::where('department', 'OTT')->get();
    return view('employee.departments.ott', compact('employees'));
}

public function otEmployees()
{
    $employees = \App\Models\EmployeeDetail::where('department', 'OT')->get();
    return view('employee.departments.ot', compact('employees'));
}

public function atEmployees()
{
    $employees = \App\Models\EmployeeDetail::where('department', 'AT')->get();
    return view('employee.departments.at', compact('employees'));
}

public function otrEmployees()
{
    $employees = \App\Models\EmployeeDetail::where('department', 'OTR')->get();
    return view('employee.departments.otr', compact('employees'));
}
public function edit($id)
{
    $departments = [
        'OES' => 'Oya Engineering Service',
        'OTT' => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders',
        'OT'  => 'Oya Technologies',
        'OTR' => 'Oya Training',
    ];

    $employee = EmployeeDetail::findOrFail($id);

    return view('employee.edit', compact('employee', 'departments'));
}

public function update(Request $request, $id)
{
    $employee = EmployeeDetail::findOrFail($id);

    // Validate only the types, not required
    $request->validate([
        'employee_name' => 'nullable|string|max:255',
        'department' => 'nullable|string|max:255',
        'cell_number' => 'nullable|string|max:20',
        'date_of_birth' => 'nullable|date',
        'current_location' => 'nullable|string|max:255',
        'permanent_location' => 'nullable|string|max:255',
        'emergency_contact_name' => 'nullable|string|max:255',
        'emergency_relation' => 'nullable|string|max:255',
        'emergency_cell_number' => 'nullable|string|max:20',
        'bank_name' => 'nullable|string|max:255',
        'account_title' => 'nullable|string|max:255',
        'account_number' => 'nullable|string|max:255',
        'iban' => 'nullable|string|max:255',
        'employee_image' => 'nullable|image|max:2048',
        'cnic_front' => 'nullable|image|max:2048',
        'cnic_back' => 'nullable|image|max:2048',
        'emergency_cnic_front' => 'nullable|image|max:2048',
        'emergency_cnic_back' => 'nullable|image|max:2048',
    ]);

    foreach ($request->except(['_token', '_method', 'employee_image', 'cnic_front', 'cnic_back', 'emergency_cnic_front', 'emergency_cnic_back']) as $key => $value) {
        if (!is_null($value) && $value !== '') {
            $employee->$key = $value;
        }
    }

    if ($request->hasFile('employee_image')) {
        if ($employee->employee_image_path) {
            Storage::disk('public')->delete($employee->employee_image_path);
        }
        $employee->employee_image_path = $request->file('employee_image')->store('employee_images', 'public');
    }

    if ($request->hasFile('cnic_front')) {
        if ($employee->cnic_front_path) {
            Storage::disk('public')->delete($employee->cnic_front_path);
        }
        $employee->cnic_front_path = $request->file('cnic_front')->store('cnic_images', 'public');
    }

    if ($request->hasFile('cnic_back')) {
        if ($employee->cnic_back_path) {
            Storage::disk('public')->delete($employee->cnic_back_path);
        }
        $employee->cnic_back_path = $request->file('cnic_back')->store('cnic_images', 'public');
    }

    if ($request->hasFile('emergency_cnic_front')) {
        if ($employee->emergency_cnic_front_path) {
            Storage::disk('public')->delete($employee->emergency_cnic_front_path);
        }
        $employee->emergency_cnic_front_path = $request->file('emergency_cnic_front')->store('emergency_cnic_images', 'public');
    }

    if ($request->hasFile('emergency_cnic_back')) {
        if ($employee->emergency_cnic_back_path) {
            Storage::disk('public')->delete($employee->emergency_cnic_back_path);
        }
        $employee->emergency_cnic_back_path = $request->file('emergency_cnic_back')->store('emergency_cnic_images', 'public');
    }

    $employee->save();

    return redirect()->route('employee.index')->with('success', 'Employee details updated successfully!');
}


public function destroy($id)
{
    $employee = EmployeeDetail::findOrFail($id);

    // Delete stored images if exist
    Storage::disk('public')->delete([
        $employee->employee_image_path,
        $employee->cnic_front_path,
        $employee->cnic_back_path,
        $employee->emergency_cnic_front_path,
        $employee->emergency_cnic_back_path,
    ]);

    $employee->delete();

    return redirect()->route('employee.index')->with('success', 'Employee deleted successfully!');
}

    public function showForm()
    {
       
    $departments = [
         'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
    ];

    return view('employee.form', compact('departments'));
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
            'date_of_birth' => 'required|date',
'current_location' => 'required|string|max:255',
'permanent_location' => 'required|string|max:255',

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

        Auth::user()->employeeDetail()->create([
            
    'employee_name' => $request->employee_name,
    'department' => $request->department,
    'employee_image_path' => $employeeImagePath,
    'cnic_front_path' => $cnicFrontPath,
    'cnic_back_path' => $cnicBackPath,
    'cell_number' => $request->cell_number,
    'date_of_birth' => $request->date_of_birth,
    'current_location' => $request->current_location,
    'permanent_location' => $request->permanent_location,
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

public function viewAllDetails()
{
    // Fetch all employee details
    $employees = \App\Models\EmployeeDetail::all();

    // Pass it to the view
    return view('employee.all-details', compact('employees'));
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
        $user = Auth::user();

        // 🔒 Redirect if employee details not filled
        if (!$user->employeeDetail) {
            return redirect()->route('employee.details.form')
                ->with('info', 'Please complete your employee details first');
        }

        $today = Carbon::today();

        // 🎉 Upcoming Birthdays
        $users = User::with('employeeDetail')->get();
        $upcomingBirthdays = $users->filter(function ($u) use ($today) {
            if (!$u->employeeDetail || !$u->employeeDetail->date_of_birth) return false;
            $dob = Carbon::parse($u->employeeDetail->date_of_birth);
            $nextBirthday = $dob->copy()->year($today->year);
            if ($nextBirthday->isPast()) $nextBirthday->addYear();
            return $today->diffInDays($nextBirthday) <= 7;
        });

        // 🧾 Leave Stats
        $email = $user->email;
        $year = now()->year;

        $leaves = Leave::where('employee_email', $email)
            ->whereYear('created_at', $year)
            ->get();

        $balance = LeaveBalance::firstOrCreate(
            ['employee_email' => $email],
            ['total_leaves' => 28, 'used_leaves' => 0, 'remaining_leaves' => 28]
        );

        $totalLeaves = $leaves->sum('total_days');
        $approvedLeaves = $leaves->where('status', 'approved')->sum('total_days');
        $pendingLeaves = $leaves->where('status', 'pending')->sum('total_days');
        $rejectedLeaves = $leaves->where('status', 'rejected')->sum('total_days');
        $remainingLeaves = $balance->remaining_leaves;

        $currentMonth = now()->format('Y-m');
        $currentMonthSalarySlip = SalarySlip::where('user_id', $user->id)
            ->where('month', $currentMonth)
            ->first();

        $salarySlips = SalarySlip::where('user_id', $user->id)
            ->orderBy('month', 'desc')
            ->get();

        $tasks = SalesmanTask::whereJsonContains('assigned_to', (string) $user->id)
            ->with(['progresses' => function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('approval_status', 'approved')
                    ->orderBy('created_at', 'desc');
            }])
            ->orderBy('created_at', 'desc')
            ->orderBy('overall_priority', 'desc')
            ->orderBy('end_date', 'asc')
            ->get()
            ->map(function ($task) use ($user) {
                $totalTasks = count($task->tasks ?? []);
                $userProgress = $task->progresses->first();
                $completedTasks = $userProgress ? count(array_filter($userProgress->task_completion ?? [])) : 0;
                $percent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

                // Individual task breakdown
                $taskDetails = [];
                if ($task->tasks) {
                    foreach ($task->tasks as $index => $taskItem) {
                        $priority = $task->task_priorities[$index] ?? 'medium';
                        $isCompleted = $userProgress && isset($userProgress->task_completion[$index]) && $userProgress->task_completion[$index];
                        $taskDetails[] = [
                            'name' => $taskItem,
                            'priority' => $priority,
                            'completed' => $isCompleted,
                            'index' => $index
                        ];
                    }
                }

                // Time & progress calculations
                $start = Carbon::parse($task->start_date);
                $end = Carbon::parse($task->end_date);
                $now = Carbon::now();
                $totalDays = $start->diffInDays($end);
                $daysPassed = $start->diffInDays($now);
                $daysRemaining = $now->diffInDays($end);
                $timePercentage = $totalDays > 0 ? min(100, round(($daysPassed / $totalDays) * 100)) : 0;
                $isExpired = $now->gt($end);

                $task->progress = $percent;
                $task->completed_tasks = $completedTasks;
                $task->total_tasks = $totalTasks;
                $task->userProgress = $userProgress;
                $task->task_details = $taskDetails;
                $task->time_remaining = $daysRemaining > 0 ? $daysRemaining : 0;
                $task->time_percentage = $timePercentage;
                $task->is_overdue = $isExpired && $percent < 100;
                $task->is_urgent = $daysRemaining <= 2 && $percent < 100 && !$isExpired;
                $task->is_expired = $isExpired;
                $task->is_active = !$isExpired && $percent < 100;

                return $task;
            });

        // 📈 Task performance stats
        $progressStats = $this->calculateRealProgressStats($tasks);

        // ⚠️ Total expired tasks and penalty
        $totalExpiredTasks = $tasks->where('is_expired', true)->where('progress', '<', 100)->count();
        $totalExpiredPenalty =
            ($progressStats['daily']['expired_penalty'] ?? 0) +
            ($progressStats['weekly']['expired_penalty'] ?? 0) +
            ($progressStats['monthly']['expired_penalty'] ?? 0) +
            ($progressStats['yearly']['expired_penalty'] ?? 0);

     return view('employee.dashboard', compact(
    'upcomingBirthdays',
    'leaves',
    'totalLeaves',
    'approvedLeaves',
    'pendingLeaves',
    'rejectedLeaves',
    'remainingLeaves',
    'balance',
    'currentMonthSalarySlip',
    'salarySlips',
    'tasks',
    'progressStats',
    'totalExpiredTasks',
    'totalExpiredPenalty'
));

    }

    // 🧮 Progress Statistics Calculation
    private function calculateRealProgressStats($tasks)
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $weekStart = $now->copy()->startOfWeek()->toDateString();
        $weekEnd = $now->copy()->endOfWeek()->toDateString();
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();
        $yearStart = $now->copy()->startOfYear()->toDateString();
        $yearEnd = $now->copy()->endOfYear()->toDateString();

        $stats = [
            'daily' => ['completed' => 0, 'total' => 0, 'progress' => 0, 'expired_penalty' => 0, 'expired_count' => 0, 'adjusted_progress' => 0],
            'weekly' => ['completed' => 0, 'total' => 0, 'progress' => 0, 'expired_penalty' => 0, 'expired_count' => 0, 'adjusted_progress' => 0],
            'monthly' => ['completed' => 0, 'total' => 0, 'progress' => 0, 'expired_penalty' => 0, 'expired_count' => 0, 'adjusted_progress' => 0],
            'yearly' => ['completed' => 0, 'total' => 0, 'progress' => 0, 'expired_penalty' => 0, 'expired_count' => 0, 'adjusted_progress' => 0],
        ];

        foreach ($tasks as $task) {
            $taskDate = Carbon::parse($task->created_at)->toDateString();
            $isExpired = $task->is_expired && $task->progress < 100;
            $penalty = $isExpired ? ($task->total_tasks - $task->completed_tasks) * 0.5 : 0;

            $periods = [
                'daily' => ($taskDate == $today),
                'weekly' => ($taskDate >= $weekStart && $taskDate <= $weekEnd),
                'monthly' => ($taskDate >= $monthStart && $taskDate <= $monthEnd),
                'yearly' => ($taskDate >= $yearStart && $taskDate <= $yearEnd),
            ];

            foreach ($periods as $period => $match) {
                if ($match) {
                    $stats[$period]['completed'] += $task->completed_tasks;
                    $stats[$period]['total'] += $task->total_tasks;
                    $stats[$period]['expired_penalty'] += $penalty;
                    if ($isExpired) $stats[$period]['expired_count']++;
                }
            }
        }

        foreach ($stats as $period => &$data) {
            $data['progress'] = $data['total'] > 0 ? round(($data['completed'] / $data['total']) * 100) : 0;
            $adjustedCompleted = max(0, $data['completed'] - $data['expired_penalty']);
            $data['adjusted_progress'] = $data['total'] > 0 ? round(($adjustedCompleted / $data['total']) * 100) : 0;
            $data['adjusted_progress'] = max(0, $data['adjusted_progress']);
        }

        return $stats;
    }


}