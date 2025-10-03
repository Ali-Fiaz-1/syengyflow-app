<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */

// public function __construct()
// {
//     $this->middleware('permission:role-list')->only(['index', 'show']);
//     $this->middleware('permission:role-create')->only(['create', 'store']);
//     $this->middleware('permission:role-edit')->only(['edit', 'update']);
//     $this->middleware('permission:role-delete')->only(['destroy']);
// }


    public function index()
    {
   $roles = Role::all();
   return view('roles.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions=Permission::all();
        return view('roles.create',compact('permissions'));
    }

   
public function store(Request $request)
{
 $validate=$request->validate([
        'name' => 'required|string|unique:roles,name',
       
    ]);

    // Create role
    $role = Role::create($validate);

    // Sync permissions by fetching models from IDs
    if ($request->has('permissions')) {
        $permissions = Permission::whereIn('id', $request->permissions)->get();
        $role->syncPermissions($permissions);
    }

    return redirect()->route('roles.index')->with('success', 'Role created successfully.');
}


  
    public function show(string $id)
    {
        $role=Role::findOrFail($id);
        $permissions=Permission::all();
        return view('roles.show',compact('role','permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role=Role::findOrFail($id);
        $permissions=Permission::all();
        return view('roles.edit',compact('role','permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $validate=$request->validate([
            'name'=>'required'
        ]);
        $role=Role::findOrFail($id);
        $role->update($validate);
        if ($request->has('permissions')) {
        $permissions = Permission::whereIn('id', $request->permissions)->get();
        $role->syncPermissions($permissions);
    }

    return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role=Role::findOrFail($id);
        $role->delete();
        return redirect()->route('roles.index');
    }
}
