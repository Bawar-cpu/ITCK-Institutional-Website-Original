<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lab;
use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;

class LabController extends Controller
{
    public function index()
    {
        $labs = Lab::paginate(15);
        return view('backend.admin.labs.index', compact('labs'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();
        return view('backend.admin.labs.create', compact('departments','teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'head_teacher_id' => 'nullable|exists:teachers,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('labs', 'public');
        }

        Lab::create($data);
        return redirect()->route('admin.labs.index')->with('success', 'Lab added');
    }

    public function show($id)
    {
        $lab = Lab::findOrFail($id);
        return view('backend.admin.labs.show', compact('lab'));
    }

    public function edit($id)
    {
        $lab = Lab::findOrFail($id);
        $departments = Department::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();
        return view('backend.admin.labs.edit', compact('lab','departments','teachers'));
    }

    public function update(Request $request, $id)
    {
        $lab = Lab::findOrFail($id);
        $data = $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'head_teacher_id' => 'nullable|exists:teachers,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            // delete old image
            if ($lab->image && Storage::disk('public')->exists($lab->image)) {
                Storage::disk('public')->delete($lab->image);
            }
            $data['image'] = $request->file('image')->store('labs', 'public');
        }

        $lab->update($data);
        return redirect()->route('admin.labs.index')->with('success', 'Lab updated');
    }

    public function destroy($id)
    {
        $lab = Lab::findOrFail($id);
        $lab->delete();
        return back()->with('success', 'Lab deleted');
    }
}
