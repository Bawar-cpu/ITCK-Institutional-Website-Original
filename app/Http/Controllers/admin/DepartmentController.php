<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::paginate(20);
        return view('backend.admin.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('backend.admin.departments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
        ]);

        Department::create($data);
        return redirect()->route('admin.departments.index')->with('success', 'Department added');
    }

    public function show($id)
    {
        $department = Department::findOrFail($id);
        return view('backend.admin.departments.show', compact('department'));
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('backend.admin.departments.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
        ]);
        $department->update($data);
        return back()->with('success', 'Department updated');
    }

    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return back()->with('success', 'Department deleted');
    }
}
