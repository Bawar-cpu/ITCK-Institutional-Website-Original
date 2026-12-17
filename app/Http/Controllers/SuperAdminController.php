<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Department;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Researching;
use App\Models\SuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SuperAdminController extends Controller
{
    // Show all admins page
    public function adminsPage()
    {
        $admins = \App\Models\Admin::all();
        return view('superadmin.admin.admins', compact('admins'));
    }

    // Resource compatibility
    public function index()
    {
        return $this->adminsPage();
    }

    // Show add admin form
    public function addAdminPage()
    {
        $superAdmins = SuperAdmin::all();
        return view('superadmin.admin.add_admin', compact('superAdmins'));
    }

    public function create()
    {
        return $this->addAdminPage();
    }

    // Store a new admin created by super admin
    public function store(Request $request)
    {
        $data = $request->validate([
            'super_admin_id' => 'nullable|exists:super_admins,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:50',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['password'] = Hash::make($data['password']);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('admins', 'public');
        }

        Admin::create($data);

        return redirect()->route('superadmin.admins.page')->with('success', 'Admin created successfully.');
    }

    // Show single admin details
    public function show($id)
    {
        $admin = Admin::with('superAdmin')->findOrFail($id);
        return view('superadmin.admin.show_admin', compact('admin'));
    }

    // Show edit form
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        $superAdmins = SuperAdmin::all();
        return view('superadmin.admin.edit_admin', compact('admin','superAdmins'));
    }

    // Update admin
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $data = $request->validate([
            'super_admin_id' => 'nullable|exists:super_admins,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:50',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Handle profile photo replacement
        if ($request->hasFile('profile_photo')) {
            // delete old file if exists
            if ($admin->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($admin->profile_photo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($admin->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('admins', 'public');
        }

        $admin->update($data);

        return redirect()->route('superadmin.admins.page')->with('success', 'Admin updated successfully.');
    }

    public function dashboard()
    {
        // Basic statistics
        $stats = [
            'admins' => Admin::count(),
            'departments' => Department::count(),
            'teachers' => Teacher::count(),
            'students' => Student::count(),
            'research' => Researching::count(),
            'active_users' => Admin::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        // Research statistics by type
        $researchStats = [
            'AI' => Researching::where('research_type', 'AI')->count(),
            'Machine Learning' => Researching::where('research_type', 'Machine Learning')->count(),
            'Data Science' => Researching::where('research_type', 'Data Science')->count(),
            'Ongoing' => Researching::where('status', 'Ongoing')->count(),
            'Completed' => Researching::where('status', 'Completed')->count(),
            'Published' => Researching::where('status', 'Published')->count(),
        ];

        // Recent admins
        $recentAdmins = Admin::with('superAdmin')
            ->latest()
            ->take(5)
            ->get();

        // Departments with counts
        $departments = Department::withCount(['teachers', 'students'])
            ->with('admin')
            ->latest()
            ->take(5)
            ->get();

        // Top performing students
        $topStudents = Student::with('department')
            ->where('gpa', '>', 3.5)
            ->orderBy('gpa', 'desc')
            ->take(5)
            ->get();

        // Recent activities (simulated - you might want to create an activity log)
        $recentActivities = $this->getRecentActivities();

        return view('superadmin.dashboard', compact(
            'stats',
            'researchStats',
            'recentAdmins',
            'departments',
            'topStudents',
            'recentActivities'
        ));
    }

    private function getRecentActivities()
    {
        // This is a simulated activity feed
        // In a real application, you'd have an activity log table
        return [
            [
                'icon' => 'user-plus',
                'color' => 'blue',
                'message' => 'New admin account created: John Doe',
                'time' => '2 hours ago'
            ],
            [
                'icon' => 'building',
                'color' => 'green',
                'message' => 'New department added: Computer Science',
                'time' => '5 hours ago'
            ],
            [
                'icon' => 'chalkboard-teacher',
                'color' => 'purple',
                'message' => 'Teacher profile updated: Dr. Sarah Wilson',
                'time' => '1 day ago'
            ],
            [
                'icon' => 'user-graduate',
                'color' => 'indigo',
                'message' => '5 new students registered',
                'time' => '2 days ago'
            ],
            [
                'icon' => 'flask',
                'color' => 'blue',
                'message' => 'Research project status changed to Published',
                'time' => '3 days ago'
            ],
        ];
    }

    // Delete an admin
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('superadmin.admins.page')->with('success', 'Admin deleted successfully.');
    }
}
