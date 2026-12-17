<?php

namespace App\Http\Controllers;

use App\Models\Student;

class StudentController extends Controller
{
    // Show all students page
    public function studentsPage()
    {
        $students = Student::with('department')->get();
        return view('superadmin.students.add_student', compact('students'));
    }
}
