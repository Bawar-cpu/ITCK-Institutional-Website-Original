<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Department;
use App\Models\Lab;
class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
      public function index()
    {
        // Count data from database
        $totalStudents = Student::count();
        $totalDepartment = Department::count();
        $totalLabs = Lab::count();

        // Pass to view
        return view('frontend.topStudent.index', compact(
            'totalStudents',
            'totalDepartment',
            'totalLabs'
        ));
    }
    public function index1(Request $request)
    {
        $query = Student::query();

        // فلټرونه (Filters)
        if ($request->hire_date && $request->hire_date !== 'all') {
            $query->whereYear('hire_date', $request->hire_date);
        }

        if ($request->gpa && $request->gpa !== 'all') {
            $query->where('gpa', '>=', $request->gpa);
        }

        if ($request->specialization && $request->specialization !== 'all') {
            $query->where('specialization', $request->specialization);
        }

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // ترتیب (Sort)
        if ($request->sort === 'gpa-desc') {
            $query->orderBy('gpa', 'desc');
        } elseif ($request->sort === 'gpa-asc') {
            $query->orderBy('gpa', 'asc');
        } elseif ($request->sort === 'hire_date') {
            $query->orderBy('hire_date', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        // Allow client to request a custom per-page size (default to 12)
        $perPage = (int) ($request->get('per_page', 12));
        if ($perPage <= 0) {
            $perPage = 12;
        }

        $students = $query->paginate($perPage);

        return response()->json($students);
    }


public function studentsPage()
{
    $students = Student::all();
    $departments = Department::all(); // <-- دا دې ګډ شوی وي
    return view('superadmin.students.students', compact('students', 'departments'));
}
    public function index2()
    {
        $students = Student::all();
        return view('superadmin.students.students', compact('students'));
    }
/**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // For super-admin create page show the admin view with departments
        $departments = Department::all();
        return view('superadmin.students.add_student', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'achivment' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'gpa' => 'nullable|numeric|min:0|max:4',
            'Hire_date' => 'nullable|date',
            'specialization' => 'nullable|string|max:50',
            'status' => 'nullable|in:active,Graduated,Exchange',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('students', 'public');
        }

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'achivment' => $request->achivment,
            'department_id' => $request->department_id,
            'gpa' => $request->gpa,
            'Hire_date' => $request->Hire_date,
            'specialization' => $request->specialization,
            'status' => $request->status,
            'image' => $imagePath,
        ]);

        return redirect()->route('superadmin.students.page')
                         ->with('success', 'Student added successfully!');
    }
    /**
     * Display the specified resource.
     */
public function show($id)
{
    // Find student by ID + load related department
    $student = Student::with(['department', 'department.teachers', 'department.labs'])
                    ->findOrFail($id);

    if (!$student) {
        abort(404, 'Student not found.');
    }

    // If request comes from super-admin prefixed route, show admin view
    if (request()->is('super-admin/*')) {
        return view('superadmin.students.show_student', compact('student'));
    }

    return view('frontend.topStudent.show', compact('student'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $student = Student::with(['department', 'department.teachers', 'department.labs'])
                    ->findOrFail($id);
    $departments = Department::all();
    return view('superadmin.students.edit_student', compact('student', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'achivment' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'gpa' => 'nullable|numeric|min:0|max:4',
            'Hire_date' => 'nullable|date',
            'specialization' => 'nullable|string|max:50',
            'status' => 'nullable|in:active,Graduated,Exchange',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('students', 'public');
            $data['image'] = $imagePath;
        }

        $student->update($data);

        return redirect()->route('superadmin.students.page')
                         ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('superadmin.students.page')
                         ->with('success', 'Student deleted successfully!');
    }
}
