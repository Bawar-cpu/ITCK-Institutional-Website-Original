<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\Teacher;
use App\Models\Department;
use App\Models\Researching;
use Illuminate\Support\Facades\Storage;
class ResearchingController extends Controller
{
    public function index()
    {
        $researches = Researching::with(['teacher', 'department'])->latest()->paginate(12);
        return view('superadmin.research.research', compact('researches'));
    }
    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'research_type' => 'required|in:AI,Machine Learning,Data Science',
            'status' => 'required|in:Ongoing,Completed,Published',
               'file' => 'nullable|file|mimes:pdf,doc,docx,zip|max:10240',
               'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('research_files', 'public');
            $data['file_path'] = $path;
        }

           if ($request->hasFile('cover_image')) {
               $data['cover_image'] = $request->file('cover_image')->store('research_images', 'public');
           }

        Researching::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'teacher_id' => $data['teacher_id'] ?? null,
            'research_type' => $data['research_type'],
            'status' => $data['status'],
               'file_path' => $data['file_path'] ?? null,
               'cover_image' => $data['cover_image'] ?? null,
        ]);

        return redirect()->route('superadmin.research.index')->with('success', 'Research project saved.');
    }

    public function create()
    {
        $teachers = Teacher::all();
        $departments = Department::all();
        return view('superadmin.research.add_research', compact('teachers','departments'));
    }

    public function show($id)
    {
        $research = Researching::with(['department','teacher'])->findOrFail($id);
        return view('superadmin.research.show_research', compact('research'));
    }

    public function edit($id)
    {
        $research = Researching::findOrFail($id);
        $teachers = Teacher::all();
        $departments = Department::all();
        return view('superadmin.research.edit_research', compact('research','teachers','departments'));
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        $research = Researching::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'research_type' => 'required|in:AI,Machine Learning,Data Science',
            'status' => 'required|in:Ongoing,Completed,Published',
               'file' => 'nullable|file|mimes:pdf,doc,docx,zip|max:10240',
               'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        if ($request->hasFile('file')) {
            // remove old file if exists
            if ($research->file_path && Storage::disk('public')->exists($research->file_path)) {
                Storage::disk('public')->delete($research->file_path);
            }
            $path = $request->file('file')->store('research_files', 'public');
            $data['file_path'] = $path;
        }

           if ($request->hasFile('cover_image')) {
               if ($research->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($research->cover_image)) {
                   \Illuminate\Support\Facades\Storage::disk('public')->delete($research->cover_image);
               }
               $path = $request->file('cover_image')->store('research_images', 'public');
               $data['cover_image'] = $path;
           }

        $research->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'teacher_id' => $data['teacher_id'] ?? null,
            'research_type' => $data['research_type'],
            'status' => $data['status'],
               'file_path' => $data['file_path'] ?? $research->file_path,
               'cover_image' => $data['cover_image'] ?? $research->cover_image,
        ]);

        return redirect()->route('superadmin.research.index')->with('success', 'Research updated.');
    }

    public function destroy($id)
    {
        $research = Researching::findOrFail($id);
        // delete stored file
        if ($research->file_path && Storage::disk('public')->exists($research->file_path)) {
            Storage::disk('public')->delete($research->file_path);
        }
        $research->delete();
        return redirect()->route('superadmin.research.index')->with('success', 'Research deleted.');
    }
}
