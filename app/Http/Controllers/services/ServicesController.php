<?php

namespace App\Http\Controllers\services;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Lab;
use App\Models\Teacher;
use App\Models\Researching;

class ServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departmentCount = Department::count();
        $labCount = Lab::count();
        $teacherCount = Teacher::count();
        $researchCount = Researching::count();

        $stats = [
            [
                'label' => 'Departments',
                'value' => $departmentCount,
                'icon' => 'fa-building',
                'color' => 'bg-sky-500',
            ],
            [
                'label' => 'Labs & Facilities',
                'value' => $labCount,
                'icon' => 'fa-flask',
                'color' => 'bg-amber-500',
            ],
            [
                'label' => 'Expert Faculty',
                'value' => $teacherCount,
                'icon' => 'fa-user-tie',
                'color' => 'bg-emerald-500',
            ],
            [
                'label' => 'Research Projects',
                'value' => $researchCount,
                'icon' => 'fa-lightbulb',
                'color' => 'bg-indigo-500',
            ],
        ];

        $featureDepartments = Department::withCount(['teachers', 'labs', 'students', 'researchProjects'])
            ->orderByDesc('labs_count')
            ->take(4)
            ->get();

        $recentLabs = Lab::with(['department', 'headTeacher'])
            ->latest()
            ->take(6)
            ->get();

        $featuredResearch = Researching::with(['teacher', 'department'])
            ->latest()
            ->take(4)
            ->get();

        $leadFaculty = Teacher::with('department')
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.services.index', compact(
            'stats',
            'featureDepartments',
            'recentLabs',
            'featuredResearch',
            'leadFaculty'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
