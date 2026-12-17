<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Lab;
use App\Models\Researching;

class DepartmentController extends Controller
{
    // Show all departments page
    public function departmentsPage()
    {
        $departments = \App\Models\Department::withCount(['teachers', 'students'])->get();
        return view('superadmin.departments.departments', compact('departments'));
    }

    // Show add department form
    public function addDepartmentPage()
    {
        $admins = \App\Models\Admin::all();
        return view('superadmin.departments.add_department', compact('admins'));
    }
    // Show all departments
    public function index()
    {
        $departments = Department::with(['teachers', 'students', 'researchProjects'])->get();

        // Calculate totals
        $totalTeachers = Teacher::count();
        $totalStudents = Student::count();
        $totalLabs = Lab::count();

        // Get featured teachers (limit to 4)
        $featuredTeachers = Teacher::with('department')->take(4)->get();

        // Get research projects (limit to 3)
        $researchProjects = Researching::with(['department', 'teacher'])->take(3)->get();

        // Department categories and colors
        $departmentCategories = [
            'engineering' => ['key' => 'engineering', 'label' => 'Engineering'],
            'technology' => ['key' => 'technology', 'label' => 'Technology'],
            'science' => ['key' => 'science', 'label' => 'Science'],
            'environment' => ['key' => 'environment', 'label' => 'Environment'],
            'business' => ['key' => 'business', 'label' => 'Business'],
        ];

        $departmentColors = [
            'engineering' => ['from' => 'blue-500', 'to' => 'blue-700', 'bg' => 'blue-100', 'text' => 'blue-800', 'dark_bg' => 'blue-900', 'dark_text' => 'blue-200'],
            'technology' => ['from' => 'indigo-500', 'to' => 'indigo-700', 'bg' => 'indigo-100', 'text' => 'indigo-800', 'dark_bg' => 'indigo-900', 'dark_text' => 'indigo-200'],
            'science' => ['from' => 'green-500', 'to' => 'green-700', 'bg' => 'green-100', 'text' => 'green-800', 'dark_bg' => 'green-900', 'dark_text' => 'green-200'],
            'environment' => ['from' => 'teal-500', 'to' => 'teal-700', 'bg' => 'teal-100', 'text' => 'teal-800', 'dark_bg' => 'teal-900', 'dark_text' => 'teal-200'],
            'business' => ['from' => 'purple-500', 'to' => 'purple-700', 'bg' => 'purple-100', 'text' => 'purple-800', 'dark_bg' => 'purple-900', 'dark_text' => 'purple-200'],
        ];

        $departmentIcons = [
            'engineering' => 'fa-cogs',
            'technology' => 'fa-laptop-code',
            'science' => 'fa-flask',
            'environment' => 'fa-leaf',
            'business' => 'fa-chart-line'
        ];

        // Add categories to departments
        foreach ($departments as $department) {
            $deptName = strtolower($department->name);
            if (str_contains($deptName, 'computer') || str_contains($deptName, 'technology') || str_contains($deptName, 'software')) {
                $department->category = 'technology';
            } elseif (str_contains($deptName, 'material') || str_contains($deptName, 'science') || str_contains($deptName, 'chemistry') || str_contains($deptName, 'physics')) {
                $department->category = 'science';
            } elseif (str_contains($deptName, 'environment') || str_contains($deptName, 'civil')) {
                $department->category = 'environment';
            } elseif (str_contains($deptName, 'business') || str_contains($deptName, 'economic') || str_contains($deptName, 'management')) {
                $department->category = 'business';
            } else {
                $department->category = 'engineering';
            }
        }

        // If this request comes from the super-admin prefixed routes, return the admin listing
        if (request()->is('super-admin/*')) {
            $departmentsAdmin = Department::withCount(['teachers', 'students'])->get();
            return view('superadmin.departments.departments', compact('departmentsAdmin'));
        }

        return view('frontend.department.index', compact(
            'departments',
            'totalTeachers',
            'totalStudents',
            'totalLabs',
            'featuredTeachers',
            'researchProjects',
            'departmentCategories',
            'departmentColors',
            'departmentIcons'
        ));
    }

    // Resource create -> map to admin add form when under super-admin
    public function create()
    {
        if (request()->is('super-admin/*')) {
            $admins = \App\Models\Admin::all();
            return view('superadmin.departments.add_department', compact('admins'));
        }

        return $this->addDepartmentPage();
    }
    public function edit($id){
        $department = Department::findOrFail($id);
        $admins = \App\Models\Admin::all();
        return view('superadmin.departments.edit_department', compact('department', 'admins'));
    }

    // Store a new department
    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'admin_id' => 'nullable|exists:admins,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('departments', 'public');
        }

        Department::create($data);

        return redirect()->route('superadmin.departments.page')->with('success', 'Department created successfully.');
    }

    // Update department
    public function update(\Illuminate\Http\Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $data = $request->validate([
            'admin_id' => 'nullable|exists:admins,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($department->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($department->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($department->image);
            }
            $data['image'] = $request->file('image')->store('departments', 'public');
        }

        $department->update($data);

        return redirect()->route('superadmin.departments.page')->with('success', 'Department updated successfully.');
    }
    public function destroy($id)
    {
        $department = \App\Models\Department::findOrFail($id);
        $department->delete();

        return redirect()->route('superadmin.departments.page')->with('success', 'Department deleted successfully.');
    }

    // Show single department details
 public function show($id)
{
    $department = Department::with([
        'teachers',
        'labs',
        'researchProjects',
        'students'
    ])->findOrFail($id);

    // Calculate stats for THIS specific department
    $departmentStats = [
        'faculty_count' => $department->teachers->count(),
        'labs_count' => $department->labs->count(),
        'students_count' => $department->students->count(),
        'research_count' => $department->researchProjects->count()
    ];

    // Return admin view when accessed via super-admin prefix
    if (request()->is('super-admin/*')) {
        return view('superadmin.departments.show_department', compact('department', 'departmentStats'));
    }

    return view('frontend.department.show', compact('department', 'departmentStats'));
}
}

// Add this to your composer.json autoload or create a helpers.php file
if (!function_exists('getInitials')) {
    function getInitials($name) {
        if (empty($name)) return 'NN';
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            if (!empty(trim($word))) {
                $initials .= strtoupper(substr(trim($word), 0, 1));
            }
        }
        return substr($initials, 0, 2);
    }

}
