<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Target;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TargetController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:target-list')->only(['index', 'show']);
    $this->middleware('permission:target-create')->only(['create', 'store']);
    $this->middleware('permission:target-edit')->only(['edit', 'update']);
    $this->middleware('permission:target-delete')->only(['destroy']);
    $this->middleware('permission:target-view-own')->only(['myTargets']);
}

    public function index(Request $request)
    {
        $users = User::all();
        $query = Target::with(['employee', 'creator']);

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by month (format: YYYY-MM)
        if ($request->filled('month')) {
            $query->whereMonth('created_at', Carbon::parse($request->month)->month)
                  ->whereYear('created_at', Carbon::parse($request->month)->year);
        }

        // Latest month/year at top
        $targets = $query->orderBy('created_at', 'desc')->get();

        // Group by month-year for summary
        $monthlySummary = $targets->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y-m');
        })->map(function ($group) {
            return [
                'average_percentage' => round($group->avg('percentage'), 2),
                'total_targets' => $group->count()
            ];
        });

        return view('targets.index', compact('targets', 'users', 'monthlySummary'));
    }

    // ✅ Employee view — My targets
    public function myTargets(Request $request)
    {
        $user = Auth::user();
        $query = Target::where('employee_id', $user->id);

        // Filter by month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', Carbon::parse($request->month)->month)
                  ->whereYear('created_at', Carbon::parse($request->month)->year);
        }

        $targets = $query->orderBy('created_at', 'desc')->get();

        return view('targets.my_targets', compact('targets', 'user'));
    }

    // ✅ Create form
    public function create()
    {
        $users = User::all();
        return view('targets.create', compact('users'));
    }
  public function teamleadcreate()
    {
        $users = User::all();
        return view('targets.teamleadcreate', compact('users'));
    }
   public function store(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:users,id',
        'division' => 'required|string',
        'total_target' => 'required|numeric|min:0',
        'obtain_target' => 'required|numeric|min:0',
        'unit' => 'nullable|string|max:10',
        'comment' => 'nullable|string|max:500',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $percentage = $request->total_target > 0
        ? ($request->obtain_target / $request->total_target) * 100
        : 0;

    $employee = User::findOrFail($request->employee_id);

    Target::create([
        'division' => $request->division,
        'total_target' => $request->total_target,
        'obtain_target' => $request->obtain_target,
        'percentage' => $percentage,
        'unit' => $request->unit,
        'comment' => $request->comment,
        'employee_id' => $employee->id,
        'employee_name' => $employee->name,
        'employee_email' => $employee->email,
        'created_by' => Auth::id(),
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
    ]);

    return redirect()->route('home')->with('success', 'Target assigned successfully!');
}


public function edit($id)
{
    $target = Target::findOrFail($id);
    $users = User::all();

    return view('targets.edit', compact('target', 'users'));
}

public function update(Request $request, $id)
{
    $target = Target::findOrFail($id);

    $employee = User::findOrFail($request->employee_id);

    $percentage = ($request->total_target > 0)
        ? ($request->obtain_target / $request->total_target) * 100
        : 0;

    $target->update([
        'division' => $request->division,
        'total_target' => $request->total_target ?? 0,
        'obtain_target' => $request->obtain_target ?? 0,
        'percentage' => $percentage,
        'unit' => $request->unit,
        'comment' => $request->comment,
        'employee_id' => $employee->id,
        'employee_name' => $employee->name,
        'employee_email' => $employee->email,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
    ]);

    return redirect()->route('targets.index')->with('success', 'Target updated successfully!');
}


public function destroy($id)
{
    $target = Target::findOrFail($id);
    $target->delete();

    return redirect()->route('targets.index')->with('success', 'Target deleted successfully!');
}

}
