<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\EmployeeDetail;

class EmployeeImageController extends Controller
{
    public function edit()
    {
        $employeeDetail = Auth::user()->employeeDetail;
        
        if (!$employeeDetail) {
            return redirect()->route('home')->with('error', 'Employee details not found.');
        }
        
        return view('employee.edit-image', compact('employeeDetail'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'employee_image' => 'required|image|max:2048',
        ]);

        $employeeDetail = Auth::user()->employeeDetail;
        
        if (!$employeeDetail) {
            return redirect()->route('home')->with('error', 'Employee details not found.');
        }

        // Delete old image if exists
        if ($employeeDetail->employee_image_path) {
            Storage::disk('public')->delete($employeeDetail->employee_image_path);
        }

        // Store new image
        $imagePath = $request->file('employee_image')->store('employee_images', 'public');

        // Update image path
        $employeeDetail->update([
            'employee_image_path' => $imagePath
        ]);

        return redirect()->route('employee.details.view')->with('success', 'Employee image updated successfully!');
    }
}