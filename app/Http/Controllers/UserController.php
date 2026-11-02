<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function __construct()
{
    $this->middleware('permission:user-list')->only(['index', 'show']);
    $this->middleware('permission:user-create')->only(['create', 'store']);
    $this->middleware('permission:user-edit')->only(['edit', 'update']);
    $this->middleware('permission:user-delete')->only(['destroy']);
}

    public function index()
    {
        $users=User::all();
     return view('users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles=Role::all();
        return view('users.create',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',

            // ✅ New fields
            'employee_id' => 'nullable|string|max:50',
            'division' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'designation' => 'nullable|string|max:100',
            'basic_salary' => 'nullable|numeric|min:0',
            'mobile_allowance' => 'nullable|numeric|min:0',
        ]);

        $user = User::create($validated);
        $user->syncRoles($request->roles ?? []);

        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user=User::find($id);
        return view('users.show',compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id)
{
    $user = User::findOrFail($id);
    $roles = Role::all();
    return view('users.edit', compact('user', 'roles'));
}
public function getEmployee($id)
{
    $user = \App\Models\User::find($id);

    if (!$user) {
        return response()->json(['error' => 'Employee not found'], 404);
    }

    return response()->json([
        'employee_id' => $user->employee_id,
        'name' => $user->name,
        'division' => $user->division,
        'department' => $user->department,
        'basic_salary' => $user->basic_salary,
    ]);
}

public function update(Request $request, string $id)
{
    // Find the user
    $user = User::findOrFail($id);

    // Update all fields manually
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;

    $user->employee_id = $request->employee_id;
    $user->division = $request->division;
    $user->department = $request->department;
    $user->designation = $request->designation;
    $user->basic_salary = $request->basic_salary;
    $user->mobile_allowance = $request->mobile_allowance;

    // Update password only if provided
    if (!empty($request->password)) {
        $user->password = $request->password; // auto-hash from model cast
    }

    // Save changes
    $user->save();

    // Sync roles (optional)
    $user->syncRoles($request->roles ?? []);

    return redirect()->route('users.index')->with('success', 'User updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user=User::find($id);
        $user->delete();
        return redirect()->route('users.index')->with('success','User deleted successfully');
    }
}
