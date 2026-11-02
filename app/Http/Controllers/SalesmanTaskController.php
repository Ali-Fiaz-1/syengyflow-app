<?php
namespace App\Http\Controllers;

use App\Models\SalesmanTask;
use App\Models\TaskProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Mail\TaskApprovalMail;
use Illuminate\Support\Facades\Mail;

class SalesmanTaskController extends Controller {
public function __construct()
{
    $this->middleware('permission:task-list')->only([ 'show', 'userTasks']);
    $this->middleware('permission:task-create')->only(['create', 'store']);
    $this->middleware('permission:task-edit')->only(['edit', 'update']);
    $this->middleware('permission:task-delete')->only(['destroy']);
    $this->middleware('permission:task-approve')->only(['taskApproval']);
    $this->middleware('permission:task-progress')->only(['progress']);
        $this->middleware('permission:salesman-oes-users')->only(['oesUsers']);
    $this->middleware('permission:salesman-ott-users')->only(['ottUsers']);
    $this->middleware('permission:salesman-at-users')->only(['atUsers']);
    $this->middleware('permission:salesman-ot-users')->only(['otUsers']);
    $this->middleware('permission:salesman-otr-users')->only(['otrUsers']);
}

    public function create() {
        $users = User::all();
        return view('salesman_tasks.create', compact('users'));
    }
 public function teamleadcreate() {
        $users = User::all();
        return view('salesman_tasks.teamleadcreate', compact('users'));
    }
    public function store(Request $request) {
       $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tasks' => 'required|array',
            'priorities' => 'required|array',
            'assigned_to' => 'required|array',
            'task_type' => 'required|string',
            'overall_priority' => 'required|in:low,medium,high',
            'target' => 'nullable|string|max:500',
            'team_lead_id' => 'required|exists:users,id',
                'department' => 'required|in:OES,OTT,AT,OT,OTR', // dd thi

        ]);

        $task = SalesmanTask::create([
            'title' => $request->title,
            'description' => $request->description,
            'tasks' => $request->tasks,
            'task_priorities' => $request->priorities,
            'assigned_to' => $request->assigned_to,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'task_type' => $request->task_type,
            'overall_priority' => $request->overall_priority,
            'target' => $request->target,
            'team_lead_id' => $request->team_lead_id,
                'department' => $request->department, 

        ]);

        return redirect()->route('home')
            ->with('success', 'Task created successfully with individual priorities!');
    }
// Shared logic
private function usersByDepartment($departmentCode)
{
    $users = User::all()->map(function ($user) use ($departmentCode) {
        $tasks = SalesmanTask::whereJsonContains('assigned_to', (string) $user->id)
            ->where('department', $departmentCode)
            ->get();

        if ($tasks->count() === 0) return null;

        $user->total_tasks = $tasks->count();
        $user->completed_tasks = $tasks->where('progress', 100)->count();
        $user->active_tasks = $tasks->where('is_active', true)->count();
        $user->expired_tasks = $tasks->where('is_expired', true)
                                     ->where('progress', '<', 100)->count();
        $user->overall_progress = $tasks->count() > 0 
            ? round($tasks->sum('progress') / $tasks->count()) 
            : 0;

        return $user;
    })->filter();

    return $users;
}

// Department-specific methods
public function oesUsers()
{
    $users = $this->usersByDepartment('OES');
    return view('salesman_tasks.departments.oes', compact('users'));
}

public function ottUsers()
{
    $users = $this->usersByDepartment('OTT');
    return view('salesman_tasks.departments.ott', compact('users'));
}

public function otUsers()
{
    $users = $this->usersByDepartment('OT');
    return view('salesman_tasks.departments.ot', compact('users'));
}

public function atUsers()
{
    $users = $this->usersByDepartment('AT');
    return view('salesman_tasks.departments.at', compact('users'));
}

public function otrUsers()
{
    $users = $this->usersByDepartment('OTR');
    return view('salesman_tasks.departments.otr', compact('users'));
}

    // All Users List Page
   public function index()
{
    $users = User::all()->map(function ($user) {
        // Get all tasks assigned to this user
        $tasks = SalesmanTask::whereJsonContains('assigned_to', (string) $user->id)
            ->with(['progresses' => function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->where('approval_status', 'approved');
            }])
            ->get();

        // Calculate stats
        $user->total_tasks = $tasks->count();
        $user->completed_tasks = $tasks->where('progress', 100)->count();
        $user->active_tasks = $tasks->where('is_active', true)->count();
        $user->expired_tasks = $tasks->where('is_expired', true)
                                     ->where('progress', '<', 100)->count();

        // Calculate average progress %
        $totalProgress = $tasks->sum('progress');
        $user->overall_progress = $tasks->count() > 0 
            ? round($totalProgress / $tasks->count()) 
            : 0;

        return $user;
    });

    return view('salesman_tasks.index', compact('users'));
}

public function userTasks($userId = null)
{
    if ($userId) {
        $user = User::findOrFail($userId);
        $users = collect([$user]);
    } else {
        $users = User::all();
        $user = auth()->user(); // Default to current user if no ID provided
    }
        
    // Get ALL tasks (not just assigned to this user)
    $tasks = SalesmanTask::with(['progresses' => function($q) use ($user) {
            $q->where('user_id', $user->id)
              ->where('approval_status', 'approved')
              ->orderBy('created_at', 'desc');
        }])
        ->orderBy('created_at', 'desc')
        ->orderBy('overall_priority', 'desc')
        ->orderBy('end_date', 'asc')
        ->get()
        ->map(function($task) use ($user) {
            // Calculate progress for this specific user
            $totalTasks = count($task->tasks ?? []);
            $userProgress = $task->progresses->first();
            $completedTasks = $userProgress ? count(array_filter($userProgress->task_completion ?? [])) : 0;
            $percent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
            
            // Get individual task status with priorities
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
            
            // Time calculations
            $start = Carbon::parse($task->start_date);
            $end = Carbon::parse($task->end_date);
            $now = Carbon::now();
            
            $totalDays = $start->diffInDays($end);
            $daysPassed = $start->diffInDays($now);
            $daysRemaining = $now->diffInDays($end);
            $timePercentage = $totalDays > 0 ? min(100, round(($daysPassed / $totalDays) * 100)) : 0;
            
            // Check if task is expired (timeline finished)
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

    // Calculate REAL progress statistics by time period (INCLUDING expired tasks with penalty)
    $progressStats = $this->calculateRealProgressStats($tasks, $user->id);

    // Calculate total expired tasks and penalty for the view
    $totalExpiredTasks = $tasks->where('is_expired', true)->where('progress', '<', 100)->count();
    $totalExpiredPenalty = ($progressStats['daily']['expired_penalty'] ?? 0) + 
                          ($progressStats['weekly']['expired_penalty'] ?? 0) + 
                          ($progressStats['monthly']['expired_penalty'] ?? 0) + 
                          ($progressStats['yearly']['expired_penalty'] ?? 0);

    return view('salesman_tasks.user_tasks', compact('user', 'users', 'tasks', 'progressStats', 'totalExpiredTasks', 'totalExpiredPenalty'));
}
public function edit($id)
{
    $task = SalesmanTask::findOrFail($id);
    $users = User::all();
    return view('salesman_tasks.edit', compact('task', 'users'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'tasks' => 'required|array',
        'priorities' => 'required|array',
        'assigned_to' => 'required|array',
        'task_type' => 'required|string',
        'overall_priority' => 'required|in:low,medium,high',
        'target' => 'nullable|string|max:500',
        'team_lead_id' => 'required|exists:users,id',
    ]);

    $task = SalesmanTask::findOrFail($id);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'tasks' => $request->tasks,
        'task_priorities' => $request->priorities,
        'assigned_to' => $request->assigned_to,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'task_type' => $request->task_type,
        'overall_priority' => $request->overall_priority,
        'target' => $request->target,
        'team_lead_id' => $request->team_lead_id,
    ]);

    return redirect()->route('salesman-tasks.index')->with('success', 'Task updated successfully!');
}

public function destroy($id)
{
    $task = SalesmanTask::findOrFail($id);
    $task->delete();

    
}

    public function dashboard() {
        $tasks = SalesmanTask::with('progresses.user')->get();
        return view('salesman_tasks.dashboard', compact('tasks'));
    }

    public function progress(Request $request, SalesmanTask $task) {
        $request->validate([
            'task_completion' => 'nullable|array',
            'comment' => 'nullable|string',
        ]);

        $taskNumber = TaskProgress::where('task_id', $task->id)
            ->where('user_id', auth()->id())
            ->count() + 1;

        // ✅ Save as pending always
        $progress = TaskProgress::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'task_completion' => $request->task_completion ?? [],
            'comment' => $request->comment,
            'task_number' => $taskNumber,
            'approval_status' => 'pending',
        ]);

        // Send mail to team lead
        $teamLead = User::find($task->team_lead_id);
        if ($teamLead) {
            Mail::to($teamLead->email)->send(
                new TaskApprovalMail($task, auth()->user(), $progress)
            );
        }

        return back()->with('success', 'Progress submitted for approval!');
    }

    public function taskApproval($progressId, $action) {
        $progress = TaskProgress::findOrFail($progressId);

        if (!in_array($action, ['approve', 'reject'])) {
            return redirect()->route('salesman-tasks.dashboard')
                ->with('error', 'Invalid action!');
        }

        // ✅ Approve or reject
        $progress->approval_status = $action === 'approve' ? 'approved' : 'rejected';
        $progress->save();

        if ($action === 'approve') {
            $indexer = new \App\Services\SkillIndexer();
            $indexer->adjustSkillsForEmployee($progress->user_id);
        }

        return redirect()->route('salesman-tasks.show', $progress->task_id)
            ->with('success', "Task progress has been {$progress->approval_status}!");
    }

    public function show(SalesmanTask $task) {
        $task->load('progresses.user');
        return view('salesman_tasks.show', compact('task'));
    }

    public function myTasks() {
        $user = auth()->user();
        
        // Get tasks with progress and order by creation date (newest first)
        $tasks = SalesmanTask::whereJsonContains('assigned_to', (string) $user->id)
            ->with(['progresses' => function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->where('approval_status', 'approved')
                  ->orderBy('created_at', 'desc');
            }])
            ->orderBy('created_at', 'desc')
            ->orderBy('overall_priority', 'desc')
            ->orderBy('end_date', 'asc')
            ->get()
            ->map(function($task) use ($user) {
                // Calculate progress
                $totalTasks = count($task->tasks ?? []);
                $userProgress = $task->progresses->first();
                $completedTasks = $userProgress ? count(array_filter($userProgress->task_completion ?? [])) : 0;
                $percent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                
                // Get individual task status with priorities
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
                
                // Time calculations
                $start = Carbon::parse($task->start_date);
                $end = Carbon::parse($task->end_date);
                $now = Carbon::now();
                
                $totalDays = $start->diffInDays($end);
                $daysPassed = $start->diffInDays($now);
                $daysRemaining = $now->diffInDays($end);
                $timePercentage = $totalDays > 0 ? min(100, round(($daysPassed / $totalDays) * 100)) : 0;
                
                // Check if task is expired (timeline finished)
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

        // Calculate REAL progress statistics by time period (INCLUDING expired tasks with penalty)
        $progressStats = $this->calculateRealProgressStats($tasks, $user->id);

        // Calculate total expired tasks and penalty for the view
        $totalExpiredTasks = $tasks->where('is_expired', true)->where('progress', '<', 100)->count();
        $totalExpiredPenalty = ($progressStats['daily']['expired_penalty'] ?? 0) + 
                              ($progressStats['weekly']['expired_penalty'] ?? 0) + 
                              ($progressStats['monthly']['expired_penalty'] ?? 0) + 
                              ($progressStats['yearly']['expired_penalty'] ?? 0);

        return view('salesman_tasks.my_tasks', compact('tasks', 'progressStats', 'totalExpiredTasks', 'totalExpiredPenalty'));
    }

    private function calculateRealProgressStats($tasks, $userId = null) {
        $now = Carbon::now();
        $today = $now->toDateString();
        $weekStart = $now->copy()->startOfWeek()->toDateString();
        $weekEnd = $now->copy()->endOfWeek()->toDateString();
        $monthStart = $now->copy()->startOfMonth()->toDateString();
        $monthEnd = $now->copy()->endOfMonth()->toDateString();
        $yearStart = $now->copy()->startOfYear()->toDateString();
        $yearEnd = $now->copy()->endOfYear()->toDateString();

        // Initialize stats with default values
        $stats = [
            'daily' => [
                'completed' => 0, 
                'total' => 0, 
                'progress' => 0,
                'expired_penalty' => 0,
                'expired_count' => 0,
                'adjusted_progress' => 0
            ],
            'weekly' => [
                'completed' => 0, 
                'total' => 0, 
                'progress' => 0,
                'expired_penalty' => 0,
                'expired_count' => 0,
                'adjusted_progress' => 0
            ],
            'monthly' => [
                'completed' => 0, 
                'total' => 0, 
                'progress' => 0,
                'expired_penalty' => 0,
                'expired_count' => 0,
                'adjusted_progress' => 0
            ],
            'yearly' => [
                'completed' => 0, 
                'total' => 0, 
                'progress' => 0,
                'expired_penalty' => 0,
                'expired_count' => 0,
                'adjusted_progress' => 0
            ]
        ];

        $penaltyClassifier = new \App\Services\PenaltyClassifier();

        foreach ($tasks as $task) {
            $taskDate = Carbon::parse($task->created_at)->toDateString();
            $isExpired = $task->is_expired && $task->progress < 100;
            
            // Calculate penalty for expired tasks (50% penalty for incomplete expired tasks)
            $scalingFactor = 1.0;
            if ($isExpired && $userId) {
                $scalingFactor = $penaltyClassifier->getPenaltyScalingFactor($userId, $task);
            }
            $penalty = $isExpired ? ($task->total_tasks - $task->completed_tasks) * 0.5 * $scalingFactor : 0;
            
            // Daily progress (tasks due today)
            if ($taskDate == $today) {
                $stats['daily']['completed'] += $task->completed_tasks;
                $stats['daily']['total'] += $task->total_tasks;
                $stats['daily']['expired_penalty'] += $penalty;
                if ($isExpired) {
                    $stats['daily']['expired_count']++;
                }
            }
            
            // Weekly progress (tasks within current week)
            if ($taskDate >= $weekStart && $taskDate <= $weekEnd) {
                $stats['weekly']['completed'] += $task->completed_tasks;
                $stats['weekly']['total'] += $task->total_tasks;
                $stats['weekly']['expired_penalty'] += $penalty;
                if ($isExpired) {
                    $stats['weekly']['expired_count']++;
                }
            }
            
            // Monthly progress (tasks within current month)
            if ($taskDate >= $monthStart && $taskDate <= $monthEnd) {
                $stats['monthly']['completed'] += $task->completed_tasks;
                $stats['monthly']['total'] += $task->total_tasks;
                $stats['monthly']['expired_penalty'] += $penalty;
                if ($isExpired) {
                    $stats['monthly']['expired_count']++;
                }
            }
            
            // Yearly progress (tasks within current year)
            if ($taskDate >= $yearStart && $taskDate <= $yearEnd) {
                $stats['yearly']['completed'] += $task->completed_tasks;
                $stats['yearly']['total'] += $task->total_tasks;
                $stats['yearly']['expired_penalty'] += $penalty;
                if ($isExpired) {
                    $stats['yearly']['expired_count']++;
                }
            }
        }

        // Calculate percentages with expired penalty
        foreach ($stats as $period => &$data) {
            // Basic progress (without penalty)
            $data['progress'] = $data['total'] > 0 ? round(($data['completed'] / $data['total']) * 100) : 0;
            
            // Adjusted progress (with expired penalty)
            $adjustedCompleted = max(0, $data['completed'] - $data['expired_penalty']);
            $data['adjusted_progress'] = $data['total'] > 0 ? round(($adjustedCompleted / $data['total']) * 100) : 0;
            
            // Ensure progress doesn't go below 0
            $data['adjusted_progress'] = max(0, $data['adjusted_progress']);
        }

        return $stats;
    }
}