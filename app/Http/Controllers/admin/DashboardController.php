<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Lab;
use App\Models\Student;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'teachers' => Teacher::count(),
            'labs' => Lab::count(),
            'students' => Student::count(),
            'departments' => Department::count(),
        ];

        return view('backend.admin.dashboard', compact('counts'));
    }
}
