<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // Show all teachers page
    public function teachersPage()
    {
        $teachers = \App\Models\Teacher::with('department')->get();
        $admins=\App\Models\Admin::all();
        return view('superadmin.teachers.teachers', compact('teachers'));
    }

    // Show add teacher form
    public function addTeacherPage()
    {
        $departments = \App\Models\Department::all();
        $admins=\App\Models\Admin::all();
        return view('superadmin.teachers.add_teacher', compact('departments','admins'));
    }
    // Resource compatible methods
    public function index()
    {
        return $this->teachersPage();
    }

    public function create()
    {
        return $this->addTeacherPage();
    }

    // Show edit teacher form
    public function edit($id)
    {
        $teacher = \App\Models\Teacher::findOrFail($id);
        $departments = \App\Models\Department::all();
        $admins = \App\Models\Admin::all();
        return view('superadmin.teachers.edit_teacher', compact('teacher', 'departments', 'admins'));
    }

    // Store a new teacher
    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'admin_id' => 'nullable|exists:admins,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:50',
            'designation' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('teachers', 'public');
        }

        \App\Models\Teacher::create($data);

        return redirect()->route('superadmin.teachers.page')->with('success', 'Teacher created successfully.');
    }

    // Update existing teacher
    public function update(\Illuminate\Http\Request $request, $id)
    {
        $teacher = \App\Models\Teacher::findOrFail($id);

        $data = $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'admin_id' => 'nullable|exists:admins,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:50',
            'designation' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('teachers', 'public');
        }

        $teacher->update($data);

        return redirect()->route('superadmin.teachers.page')->with('success', 'Teacher updated successfully.');
    }





    public function destroy($id)
    {
        $teacher = \App\Models\Teacher::findOrFail($id);
        $teacher->delete();

        return redirect()->route('superadmin.teachers.page')->with('success', 'Teacher deleted successfully.');
    }

    // Show teacher details (admin view when requested from super-admin)
    public function show($id)
    {
        $teacher = \App\Models\Teacher::with('department')->findOrFail($id);

        if (request()->is('super-admin/*')) {
            return view('superadmin.teachers.show_teacher', compact('teacher'));
        }

        // If frontend teacher show exists in future, return it; otherwise fall back to admin view
        return view('superadmin.teachers.show_teacher', compact('teacher'));
    }
}
