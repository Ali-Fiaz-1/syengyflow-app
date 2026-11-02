<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DesignationSkill;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DesignationSkillExport;
use PDF;

class DesignationSkillController extends Controller
{
   public function __construct()
{
    $this->middleware('permission:designation-list')->only(['index']);
    $this->middleware('permission:designation-create')->only(['create', 'store']);
    $this->middleware('permission:designation-edit')->only(['edit', 'update']);
    $this->middleware('permission:designation-delete')->only(['destroy']);
    $this->middleware('permission:designation-view-own')->only(['myDesignation']);
}

    public function index(Request $request)
    {
        $users = User::all();
        $query = DesignationSkill::with(['employee', 'creator']);

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', Carbon::parse($request->month)->month)
                  ->whereYear('created_at', Carbon::parse($request->month)->year);
        }

        // Latest at top
        $skills = $query->orderBy('created_at', 'desc')->get();

        // Group by month-year summary
        $monthlySummary = $skills->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y-m');
        })->map(function ($group) {
            return [
                'average' => round($group->avg('knowledge_percentage'), 2),
                'count' => $group->count()
            ];
        });

        return view('designation_skills.index', compact('skills', 'users', 'monthlySummary'));
    }

    // ✅ Employee view
    public function myDesignation(Request $request)
    {
        $user = Auth::user();
        $query = DesignationSkill::where('employee_id', $user->id);

        // Filter by month
        if ($request->filled('month')) {
            $query->whereMonth('created_at', Carbon::parse($request->month)->month)
                  ->whereYear('created_at', Carbon::parse($request->month)->year);
        }

        $skills = $query->orderBy('created_at', 'desc')->get();
        return view('designation_skills.my_designation', compact('skills', 'user'));
    }

    // ✅ Create form
    public function create()
    {
        $divisions = ['OES', 'OT', 'OTC', 'AT', 'OTT'];
        $users = User::all();
        return view('designation_skills.create', compact('divisions', 'users'));
    }

 public function teamleadcreate()
    {
        $divisions = ['OES', 'OT', 'OTC', 'AT', 'OTT'];
        $users = User::all();
        return view('designation_skills.teamleadcreate', compact('divisions', 'users'));
    }
    // ✅ Store record
    public function store(Request $request)
    {
        $request->validate([
            'division' => 'required|string',
            'employee_id' => 'required|exists:users,id',
            'designation' => 'required|string',
            'knowledge_percentage' => 'required|numeric|min:0|max:100',
            'comment' => 'nullable|string|max:500',
        ]);

        $employee = User::findOrFail($request->employee_id);

        $skill = DesignationSkill::create([
            'division' => $request->division,
            'employee_id' => $employee->id,
            'employee_name' => $employee->name,
            'employee_email' => $employee->email,
            'designation' => $request->designation,
            'knowledge_percentage' => $request->knowledge_percentage,
            'baseline_knowledge_percentage' => $request->knowledge_percentage,
            'comment' => $request->comment,
            'created_by' => Auth::id(),
        ]);

        // Trigger real-time task completion based index alignment
        $indexer = new \App\Services\SkillIndexer();
        $indexer->adjustSkillsForEmployee($employee->id);

        return redirect()->route('home')->with('success', 'Skill record created successfully!');
    }
// ✅ Edit form
public function edit($id)
{
    $skill = DesignationSkill::findOrFail($id);
    $users = User::all();
    $divisions = ['OES', 'OT', 'OTC', 'AT', 'OTT'];

    return view('designation_skills.edit', compact('skill', 'users', 'divisions'));
}

// ✅ Update record
public function update(Request $request, $id)
{
    $request->validate([
        'division' => 'required|string',
        'employee_id' => 'required|exists:users,id',
        'designation' => 'required|string',
        'knowledge_percentage' => 'required|numeric|min:0|max:100',
        'comment' => 'nullable|string|max:500',
    ]);

    $skill = DesignationSkill::findOrFail($id);
    $employee = User::findOrFail($request->employee_id);

    $skill->update([
        'division' => $request->division,
        'employee_id' => $employee->id,
        'employee_name' => $employee->name,
        'employee_email' => $employee->email,
        'designation' => $request->designation,
        'knowledge_percentage' => $request->knowledge_percentage,
        'baseline_knowledge_percentage' => $request->knowledge_percentage,
        'comment' => $request->comment,
    ]);

    // Trigger real-time task completion based index alignment
    $indexer = new \App\Services\SkillIndexer();
    $indexer->adjustSkillsForEmployee($employee->id);

    return redirect()->route('designation_skills.index')->with('success', 'Skill record updated successfully!');
}

// ✅ Delete record
public function destroy($id)
{
    $skill = DesignationSkill::findOrFail($id);
    $skill->delete();

    return redirect()->route('designation_skills.index')->with('success', 'Skill record deleted successfully!');
}

   
}
