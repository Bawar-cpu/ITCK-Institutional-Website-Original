<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::paginate(20);
        return view('backend.admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('backend.admin.students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
        ]);

        Student::create($data);
        return redirect()->route('admin.students.index')->with('success', 'Student added');
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('backend.admin.students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('backend.admin.students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
        ]);
        $student->update($data);
        return back()->with('success', 'Student updated');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return back()->with('success', 'Student deleted');
    }
}
