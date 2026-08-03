<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Designation;
use App\Models\Department; // Agar departments table bhi hai

class DesignationController extends Controller
{
    public function index()
    {
        $designations = Designation::with('department')->withCount('employees')->latest()->get();
        $departments = Department::all();
        
        return view('admin.designations.index', compact('designations', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:designations,title',
            'department_id' => 'required|integer',
        ]);

        Designation::create([
            'title' => $request->title,
            'department_id' => $request->department_id,
        ]);

        return redirect()->back()->with('success', 'Designation created successfully!');
    }

    public function update(Request $request, Designation $designation)
{
    $request->validate([
        'title' => 'required|string|max:255|unique:designations,title,' . $designation->id,
        'department_id' => 'required|exists:departments,id',
    ]);

    $designation->update([
        'title' => $request->title,
        'department_id' => $request->department_id,
    ]);

    return redirect()->back()->with('success', 'Designation updated successfully!');
}

    public function destroy(Designation $designation)
    {
        $designation->delete();
        return redirect()->back()->with('success', 'Designation deleted successfully!');
    }

    public function storeDepartment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
        ]);

        Department::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Department created successfully!');
    }
    public function updateDepartment(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
        ]);

        $department->update([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Department updated successfully!');
    }

    // Delete Department
    public function destroyDepartment(Department $department)
    {
        // Optional: Check if department has associated designations or employees before deleting
        $department->delete();

        return redirect()->back()->with('success', 'Department deleted successfully!');
    }
}