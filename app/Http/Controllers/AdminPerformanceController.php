<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SalesmanTask;
use App\Models\EmployeeEvaluation;
use App\Models\DesignationSkill;
use App\Models\AttendanceSummary;
use App\Models\Target;
use Carbon\Carbon;

class AdminPerformanceController extends Controller
{
public function __construct()
{
    $this->middleware('permission:performance-list')->only(['index', 'userPerformance']);
    $this->middleware('permission:performance-view-own')->only(['myPerformance']);
    $this->middleware('permission:performance-best')->only(['bestEmployees']);
}

    public function index(Request $request)
    {
        $month = $request->input('month') ?? Carbon::now()->format('Y-m');
        $monthStart = Carbon::parse($month)->startOfMonth();
        $monthEnd = Carbon::parse($month)->endOfMonth();

        $users = User::select('id', 'name', 'email')->get();

        $data = $users->map(function ($user) use ($monthStart, $monthEnd) {
            $stats = $this->calculatePerformance($user->id, $monthStart, $monthEnd);
            return [
                'user' => $user,
                'task' => $stats['task'],
                'evaluation' => $stats['evaluation'],
                'designation' => $stats['designation'],
                'attendance' => $stats['attendance'],
                'target' => $stats['target'],
                'overall' => $stats['overall'],
            ];
        })->sortByDesc('overall')->values();

        return view('performance.index', compact('data', 'month'));
    }

    //   Specific User Performance (Month-wise Grouped)
 
    public function userPerformance($userId)
{
    $user = User::findOrFail($userId);

    //  Collect all months where this user has activity
    $months = collect()
        ->merge(SalesmanTask::whereJsonContains('assigned_to', (string)$user->id)->pluck('created_at'))
        ->merge(EmployeeEvaluation::where('employee_id', $user->id)->pluck('evaluation_date'))
        ->merge(DesignationSkill::where('employee_id', $user->id)->pluck('created_at'))
        ->merge(AttendanceSummary::where('user_id', $user->id)->pluck('created_at'))
        ->merge(Target::where('employee_id', $user->id)->pluck('created_at'))
        ->filter()
        ->map(fn($d) => Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->sortDesc()
        ->values();

    //  Prepare performance stats for each available month
    $performanceByMonth = $months->map(function ($month) use ($user) {
        $monthStart = Carbon::parse($month)->startOfMonth();
        $monthEnd = Carbon::parse($month)->endOfMonth();
        $stats = $this->calculatePerformance($user->id, $monthStart, $monthEnd);

        return [
            'month' => $month,
            'label' => Carbon::parse($month)->format('F Y'),
            'stats' => $stats,
        ];
    });


    return view('performance.user_performance', [
        'user' => $user,
        'performanceByMonth' => $performanceByMonth,
    ]);
}
  public function bestEmployees(Request $request)
    {
        $months = collect()
            ->merge(EmployeeEvaluation::pluck('evaluation_date'))
            ->merge(DesignationSkill::pluck('created_at'))
            ->merge(SalesmanTask::pluck('created_at'))
            ->merge(Target::pluck('created_at'))
            ->merge(AttendanceSummary::pluck('created_at'))
            ->filter()
            ->map(fn($d) => Carbon::parse($d)->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        $selectedMonth = $request->input('month') ?? Carbon::now()->format('Y-m');
        $monthStart = Carbon::parse($selectedMonth)->startOfMonth();
        $monthEnd = Carbon::parse($selectedMonth)->endOfMonth();

        $users = User::all();

        $data = $users->map(function ($user) use ($monthStart, $monthEnd) {
            $stats = $this->calculatePerformance($user->id, $monthStart, $monthEnd);
            
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? 'N/A',
                'photo' => $user->profile_photo_path,
                'overall' => $stats['overall'],
                'task' => $stats['task'],
                'evaluation' => $stats['evaluation'],
                'designation' => $stats['designation'],
                'attendance' => $stats['attendance'],
                'target' => $stats['target'],
            ];
        })->filter(fn($emp) => $emp['overall'] > 0); 

        $topEmployees = $data->sortByDesc('overall')->take(3)->values();

        $honorableMentions = $data->sortByDesc('overall')->slice(3)->take(7)->values();

        return view('performance.best_employees', compact('months', 'selectedMonth', 'topEmployees', 'honorableMentions'));
    }
public function myPerformance(Request $request)
{
    $user = auth()->user();

    // ✅ Collect all unique months where this user has performance activity
    $months = collect()
        ->merge(SalesmanTask::whereJsonContains('assigned_to', (string)$user->id)->pluck('created_at'))
        ->merge(EmployeeEvaluation::where('employee_id', $user->id)->pluck('evaluation_date'))
        ->merge(DesignationSkill::where('employee_id', $user->id)->pluck('created_at'))
        ->merge(AttendanceSummary::where('user_id', $user->id)->pluck('created_at'))
        ->merge(Target::where('employee_id', $user->id)->pluck('created_at'))
        ->filter()
        ->map(fn($d) => Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->sortDesc()
        ->values();

    // ✅ Select the current month or filter month
    $month = $request->input('month') ?? ($months->first() ?? Carbon::now()->format('Y-m'));

    $monthStart = Carbon::parse($month)->startOfMonth();
    $monthEnd = Carbon::parse($month)->endOfMonth();

    // ✅ Calculate stats for the selected month
    $selectedStats = $this->calculatePerformance($user->id, $monthStart, $monthEnd);

    // ✅ Calculate stats for all available months (for table/history)
    $performanceByMonth = $months->map(function ($m) use ($user) {
        $mStart = Carbon::parse($m)->startOfMonth();
        $mEnd = Carbon::parse($m)->endOfMonth();
        $stats = $this->calculatePerformance($user->id, $mStart, $mEnd);

        return [
            'month_value' => $m,
            'month_label' => Carbon::parse($m)->format('F Y'),
            'stats' => $stats,
        ];
    });

    return view('performance.my_performance', compact('user', 'months', 'month', 'selectedStats', 'performanceByMonth'));
}


    private function calculatePerformance($userId, $monthStart, $monthEnd)
    {
        $user = User::find($userId);

        $tasks = SalesmanTask::whereJsonContains('assigned_to', (string)$user->id)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->with(['progresses' => function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('approval_status', 'approved');
            }])
            ->get();

        $totalProgress = 0;
        $totalTasks = $tasks->count();

        foreach ($tasks as $task) {
            $progress = $task->progresses->first();
            if ($progress && is_array($progress->task_completion)) {
                $completed = count(array_filter($progress->task_completion));
                $total = count($task->tasks ?? []);
                $percent = $total > 0 ? ($completed / $total) * 100 : 0;
                $totalProgress += $percent;
            }
        }

        $taskProgress = $totalTasks > 0 ? round($totalProgress / $totalTasks, 2) : 0;

        // ✅ Evaluation
        $evaluationProgress = EmployeeEvaluation::where('employee_id', $user->id)
            ->where(function ($q) use ($monthStart, $monthEnd) {
                $q->whereBetween('evaluation_date', [$monthStart, $monthEnd])
                    ->orWhere(function ($sub) use ($monthStart, $monthEnd) {
                        $sub->whereNull('evaluation_date')
                            ->whereBetween('created_at', [$monthStart, $monthEnd]);
                    });
            })
            ->avg('percentage') ?? 0;

        // ✅ Designation Skill
        $designationProgress = DesignationSkill::where('employee_id', $user->id)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->avg('knowledge_percentage') ?? 0;

        // ✅ Attendance
        $attendancePercentage = AttendanceSummary::where('user_id', $user->id)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->avg('attendance_percentage') ?? 0;

        // ✅ Target
        $targetProgress = Target::where('employee_id', $user->id)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->avg('percentage') ?? 0;

        // ✅ Weighted Overall
        $overall =
            ($taskProgress * 0.05) +
            ($evaluationProgress * 0.05) +
            ($designationProgress * 0.05) +
            ($attendancePercentage * 0.05) +
            ($targetProgress * 0.80);

      return [
    'task' => round($taskProgress, 1),
    'evaluation' => round($evaluationProgress, 1),
    'designation' => round($designationProgress, 1),
    'attendance' => round($attendancePercentage, 1),
    'target' => round($targetProgress, 1),
    'overall' => round($overall, 1),
];;
    }
    
}
