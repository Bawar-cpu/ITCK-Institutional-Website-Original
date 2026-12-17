<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::paginate(15);
        return view('backend.admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('backend.admin.teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
        ]);

        Teacher::create($data);
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher added');
    }

    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('backend.admin.teachers.show', compact('teacher'));
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('backend.admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
        ]);
        $teacher->update($data);
        return back()->with('success', 'Teacher updated');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        return back()->with('success', 'Teacher deleted');
    }
}
