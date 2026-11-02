<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EmployeeEvaluation;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeeEvaluationController extends Controller
{public function __construct()
{
    $this->middleware('permission:evaluation-list')->only(['index', 'userEvaluations']);
    $this->middleware('permission:evaluation-create')->only(['create', 'store']);
    $this->middleware('permission:evaluation-edit')->only(['edit', 'update']);
    $this->middleware('permission:evaluation-delete')->only(['destroy']);
    $this->middleware('permission:evaluation-view-own')->only(['myEvaluations']);
}

   public function index(Request $request)
    {
        $selectedMonth = $request->input('month'); // Optional filter (YYYY-MM)
        
        // Fetch all users with at least one evaluation
        $users = User::whereHas('employeeEvaluations')->get()->map(function ($user) use ($selectedMonth) {
            $evaluations = EmployeeEvaluation::where('employee_id', $user->id);

            // Apply month filter if selected
            if ($selectedMonth) {
                $evaluations->whereMonth('evaluation_date', Carbon::parse($selectedMonth)->month)
                            ->whereYear('evaluation_date', Carbon::parse($selectedMonth)->year);
            }

            $evaluations = $evaluations->get();

// Group by month (Y-m)
$grouped = $evaluations->groupBy(function ($item) {
    $date = $item->evaluation_date ?? $item->created_at;
    return Carbon::parse($date)->format('Y-m');
});

// Calculate monthly averages
$monthlyAverages = $grouped->map(function ($group) {
    return round($group->avg('percentage'), 2);
});

// Assign latest data
$user->latest_month = $monthlyAverages->sortKeysDesc()->keys()->first() ?? null;
$user->average_percentage = $monthlyAverages->sortKeysDesc()->first() ?? 0;
$user->monthlyAverages = $monthlyAverages;


            return $user;
        });

        // Sort users by latest average percentage (descending)
        $users = $users->sortByDesc('average_percentage');

        return view('evaluations.index', compact('users', 'selectedMonth'));
    }

    // ✅ Specific User Evaluations (like userTasks)
    public function userEvaluations($userId, Request $request)
    {
        $user = User::findOrFail($userId);
        $selectedMonth = $request->input('month');

        $evaluations = EmployeeEvaluation::where('employee_id', $user->id)->get();

        // Group by month
        $grouped = $evaluations->groupBy(function ($item) {
            $date = $item->evaluation_date ?? $item->created_at;
            return Carbon::parse($date)->format('Y-m');
        });

        // Monthly averages
        $monthlyAverages = $grouped->map(function ($group) {
            return round($group->avg('percentage'), 2);
        })->sortKeysDesc();

        // Apply filter
        if ($selectedMonth) {
            $evaluations = $evaluations->filter(function ($item) use ($selectedMonth) {
                $date = $item->evaluation_date ?? $item->created_at;
                return Carbon::parse($date)->format('Y-m') === $selectedMonth;
            });
        }

        return view('evaluations.user', compact('user', 'evaluations', 'monthlyAverages', 'selectedMonth'));
    }
public function employeeEvaluations()
{
    return $this->hasMany(EmployeeEvaluation::class, 'employee_id');
}
    public function create() {
        $users = User::all();
        return view('evaluations.create', compact('users'));
    }
    
    // employee create evalution 
     public function employeecreate() {
        $users = User::all();
        return view('evaluations.employeecreate', compact('users'));
    }

    public function store(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:users,id',
        'designation' => 'required|string',
        'department' => 'required|string|max:50',
        'evaluation_date' => 'required|date',
    ]);

    $fields = [
        'quality_of_work', 'synchronization', 'punctuality', 'job_knowledge',
        'learning_interest', 'problem_solving', 'team_contribution', 
        'feedback_response', 'innovation', 'work_motivation'
    ];

    $total = 0;
    foreach ($fields as $field) {
        $total += (int)$request->$field;
    }

    $percentage = round(($total / 100) * 100, 2); // Out of 100

    EmployeeEvaluation::create([
        'employee_id' => $request->employee_id,
        'evaluator_id' => Auth::id(),
        'designation' => $request->designation,
        'department' => $request->department,
        'quality_of_work' => $request->quality_of_work,
        'synchronization' => $request->synchronization,
        'punctuality' => $request->punctuality,
        'job_knowledge' => $request->job_knowledge,
        'learning_interest' => $request->learning_interest,
        'problem_solving' => $request->problem_solving,
        'team_contribution' => $request->team_contribution,
        'feedback_response' => $request->feedback_response,
        'innovation' => $request->innovation,
        'work_motivation' => $request->work_motivation,
        'comments' => $request->comments,
        'total_score' => $total,
        'percentage' => $percentage,
       'evaluation_date' => $request->evaluation_date,
    ]);

    return redirect()->route('evaluations.create')->with('success', 'Evaluation submitted successfully!');
}
public function myEvaluations(Request $request)
{
    $user = Auth::user();

    // Optional month-year filter
    $selectedMonth = $request->input('month'); // format: 2025-11

    // Fetch all evaluations
    $evaluations = EmployeeEvaluation::where('employee_id', $user->id)->get();

    // Group by evaluation_date (fallback to created_at)
    $grouped = $evaluations->groupBy(function ($item) {
        $date = $item->evaluation_date ?? $item->created_at;
        return \Carbon\Carbon::parse($date)->format('Y-m');
    });

    // Calculate monthly averages
    $monthlyAverages = $grouped->map(function ($group) {
        return $group->avg('percentage');
    });

    // Sort by latest month-year (descending)
    $monthlyAverages = $monthlyAverages->sortKeysDesc();

    // Apply filter if selected
    if ($selectedMonth) {
        $evaluations = $evaluations->filter(function ($item) use ($selectedMonth) {
            $date = $item->evaluation_date ?? $item->created_at;
            return \Carbon\Carbon::parse($date)->format('Y-m') === $selectedMonth;
        });
    }

    return view('evaluations.my', compact('evaluations', 'monthlyAverages', 'selectedMonth'));
}

}
