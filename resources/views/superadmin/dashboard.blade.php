@extends('backend.master')

@section('title', 'Super Admin Dashboard')

@section('content')
<style>
    .stats-card {
        transition: all 0.3s ease;
        border-left: 4px solid;
    }
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .admin-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .admin-card:hover {
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }
    .department-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .teacher-badge {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .research-badge {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .student-badge {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    .recent-activity {
        max-height: 400px;
        overflow-y: auto;
    }
</style>

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Super Admin Dashboard</h1>
            <p class="text-gray-600 mt-2">
                Welcome back,
                @auth('superadmin')
                   {{ auth('superadmin')->check() ? auth('superadmin')->user()->name : 'Guest' }}!
                @else
                    Super Admin!
                @endauth
                Here's your system overview.
            </p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Admins Card -->
            <div class="stats-card bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="rounded-full bg-blue-100 p-3 mr-4">
                        <i class="fas fa-users-cog text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Admins</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $stats['admins'] ?? 0 }}</h3>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('superadmin.admins.page') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All Admins →
                    </a>
                </div>
            </div>

            <!-- Departments Card -->
            <div class="stats-card bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="rounded-full bg-green-100 p-3 mr-4">
                        <i class="fas fa-building text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Departments</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $stats['departments'] ?? 0 }}</h3>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('superadmin.departments.page') }}" class="text-green-600 hover:text-green-800 text-sm font-medium">
                        Manage Departments →
                    </a>
                </div>
            </div>

            <!-- Teachers Card -->
            <div class="stats-card bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="rounded-full bg-purple-100 p-3 mr-4">
                        <i class="fas fa-chalkboard-teacher text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Teachers</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $stats['teachers'] ?? 0 }}</h3>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('superadmin.teachers.page') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                        View Teachers →
                    </a>
                </div>
            </div>

            <!-- Students Card -->
            <div class="stats-card bg-white rounded-lg shadow-sm p-6 border-l-4 border-indigo-500">
                <div class="flex items-center">
                    <div class="rounded-full bg-indigo-100 p-3 mr-4">
                        <i class="fas fa-user-graduate text-indigo-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Students</p>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $stats['students'] ?? 0 }}</h3>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('superadmin.students.page') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        View Students →
                    </a>
                </div>
            </div>
        </div>

        <!-- Research Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Research Projects -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Research Projects</h3>
                    <span class="research-badge text-white px-3 py-1 rounded-full text-sm font-bold">
                        {{ $stats['research'] ?? 0 }} Total
                    </span>
                </div>
                <div class="space-y-3">
                    @foreach(($researchStats ?? []) as $type => $count)
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">{{ $type }}</span>
                        <span class="font-semibold text-gray-900">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- System Overview -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">System Overview</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-gray-600">Storage Usage</span>
                            <span class="text-sm font-medium text-gray-600">65%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: 65%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-gray-600">Active Users</span>
                            <span class="text-sm font-medium text-gray-600">{{ $stats['active_users'] ?? 0 }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: 80%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('superadmin.add_admin.page') }}" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i> Add New Admin
                    </a>
                    <a href="{{ route('superadmin.add_department.page') }}" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                        <i class="fas fa-building mr-2"></i> Create Department
                    </a>
                    <a href="{{ route('superadmin.add_teacher.page') }}" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700">
                        <i class="fas fa-user-plus mr-2"></i> Add Teacher
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Admins -->
            <div class="bg-white rounded-lg shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-users mr-2 text-blue-600"></i>
                        Recent Admins
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse(($recentAdmins ?? []) as $admin)
                        <div class="admin-card p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                            @if(isset($admin->profile_photo) && $admin->profile_photo)
                                                <img src="{{ asset('storage/' . ltrim($admin->profile_photo, '/')) }}" alt="{{ $admin->name }}" class="w-10 h-10 rounded-full object-cover">
                                            @else
                                                <div class="rounded-full bg-blue-100 w-10 h-10 flex items-center justify-center">
                                                    <i class="fas fa-user text-blue-600"></i>
                                                </div>
                                            @endif
                                            <div class="ml-4">
                                                <h4 class="font-semibold text-gray-900">{{ $admin->name }}</h4>
                                                <p class="text-sm text-gray-600">{{ $admin->email }}</p>
                                            </div>
                                        </div>
                                <div class="text-right">
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $admin->role }}
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">{{ $admin->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <i class="fas fa-users text-gray-400 text-3xl mb-2"></i>
                            <p class="text-gray-500">No admins found</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Department Overview -->
            <div class="bg-white rounded-lg shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-sitemap mr-2 text-green-600"></i>
                        Department Overview
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse(($departments ?? []) as $department)
                        <div class="border rounded-lg p-4 hover:border-green-500 transition-colors">
                            <div class="flex items-start gap-4 mb-2">
                                @if(isset($department->image) && $department->image)
                                    <img src="{{ asset('storage/' . ltrim($department->image, '/')) }}" alt="{{ $department->name }}" class="w-16 h-16 rounded-md object-cover">
                                @else
                                    <div class="w-16 h-16 rounded-md bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                        <i class="fas fa-building text-green-600"></i>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-semibold text-gray-900">{{ $department->name }}</h4>
                                        <span class="department-badge text-white px-2 py-1 rounded-full text-xs font-bold">
                                            {{ $department->teachers_count ?? 0 }} Teachers
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($department->description ?? '', 100) }}</p>
                                    <div class="flex justify-between text-xs text-gray-500">
                                        <span>{{ $department->students_count ?? 0 }} Students</span>
                                        <span>Admin: {{ $department->admin->name ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <i class="fas fa-building text-gray-400 text-3xl mb-2"></i>
                            <p class="text-gray-500">No departments found</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities & Top Students -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
            <!-- Recent Activities -->
            <div class="bg-white rounded-lg shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-bell mr-2 text-yellow-600"></i>
                        Recent Activities
                    </h3>
                </div>
                <div class="p-6 recent-activity">
                    <div class="space-y-4">
                        @foreach(($recentActivities ?? []) as $activity)
                        <div class="flex items-start space-x-3">
                            <div class="rounded-full bg-{{ $activity['color'] ?? 'gray' }}-100 p-2 mt-1">
                                <i class="fas fa-{{ $activity['icon'] ?? 'bell' }} text-{{ $activity['color'] ?? 'gray' }}-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-900">{{ $activity['message'] ?? 'No recent activity' }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['time'] ?? '' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Top Performing Students -->
            <div class="bg-white rounded-lg shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-trophy mr-2 text-yellow-600"></i>
                        Top Performing Students
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse(($topStudents ?? []) as $student)
                        <div class="flex items-center justify-between p-3 border rounded-lg hover:border-yellow-500 transition-colors">
                            <div class="flex items-center">
                                @if(isset($student->image) && $student->image)
                                    <img src="{{ asset('storage/' . ltrim($student->image, '/')) }}" alt="{{ $student->name }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="rounded-full bg-yellow-100 w-10 h-10 flex items-center justify-center">
                                        <i class="fas fa-user-graduate text-yellow-600"></i>
                                    </div>
                                @endif
                                <div class="ml-4">
                                    <h4 class="font-semibold text-gray-900">{{ $student->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $student->department->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="student-badge text-white px-2 py-1 rounded-full text-xs font-bold">
                                    GPA: {{ $student->gpa }}
                                </span>
                                <p class="text-xs text-gray-500 mt-1">{{ $student->specialization }}</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <i class="fas fa-user-graduate text-gray-400 text-3xl mb-2"></i>
                            <p class="text-gray-500">No students found</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection
