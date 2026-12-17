<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Teacher;
use App\Models\Researching;
use App\Models\Lab;
use App\Models\Student;
class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    //   give lastest three new researhings
    $researchings = Researching::with(['teacher', 'department'])->latest()->take(3)->get();
    // top thress students (gpa high)
    $topStudents = Student::with('department')->orderByDesc('gpa')->orderByDesc('hire_date')->take(3)->get();
    $labs = Lab::with(['department', 'headTeacher'])->latest()->take(10)->get();
    return view('frontend.home.index', compact('researchings', 'labs', 'topStudents'));

    }
}
