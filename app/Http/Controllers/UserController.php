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
// public function __construct()
// {
//     $this->middleware('permission:user-list')->only(['index', 'show']);
//     $this->middleware('permission:user-create')->only(['create', 'store']);
//     $this->middleware('permission:user-edit')->only(['edit', 'update']);
//     $this->middleware('permission:user-delete')->only(['destroy']);
// }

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
    $validation = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'phone' => 'nullable|string|max:20',
        'password' => 'required'
    ]);
    
    $user = User::create($validation);
    $user->syncRoles($request->roles);
    return redirect()->route('users.index')->with('success','User created successfully');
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
        $users=User::find($id);
        $roles=Role::all();
        return view('users.edit',compact('users','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,'.$id,
        'phone' => 'nullable|string|max:20',
        'roles' => 'required|array',
        'roles.*' => 'exists:roles,id',
    ]);

    $user = User::findOrFail($id);
    $user->update($validated);

    $roleNames = Role::whereIn('id', $request->roles)->pluck('name')->toArray();
    $user->syncRoles($roleNames);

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
