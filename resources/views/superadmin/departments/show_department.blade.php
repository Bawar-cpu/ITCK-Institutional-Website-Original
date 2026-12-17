@extends('backend.master')

@section('title', 'Department Details')
@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Department: {{ $department->name }}</h2>

        <p class="text-gray-700 mb-4">{{ $department->description }}</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 border rounded">
                <h3 class="font-semibold">Teachers</h3>
                <p class="text-sm">{{ $department->teachers->count() }}</p>
            </div>
            <div class="p-4 border rounded">
                <h3 class="font-semibold">Students</h3>
                <p class="text-sm">{{ $department->students->count() }}</p>
            </div>
            <div class="p-4 border rounded">
                <h3 class="font-semibold">Research Projects</h3>
                <p class="text-sm">{{ $department->researchProjects->count() }}</p>
            </div>
        </div>
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div>
                <h3 class="font-semibold mb-2">Teachers</h3>
                @if($department->teachers->isEmpty())
                    <p class="text-sm text-gray-500">No teachers assigned.</p>
                @else
                    <ul class="space-y-2">
                        @foreach($department->teachers as $teacher)
                            <li class="flex items-center justify-between p-2 border rounded">
                                <div>
                                    <div class="font-medium">{{ $teacher->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $teacher->email ?? '-' }}</div>
                                </div>
                                <div>
                                    <a href="{{ route('superadmin.teachers.show', $teacher->id) }}" class="text-sm text-blue-600 hover:underline">View</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div>
                <h3 class="font-semibold mb-2">Students</h3>
                @if($department->students->isEmpty())
                    <p class="text-sm text-gray-500">No students enrolled.</p>
                @else
                    <ul class="space-y-2">
                        @foreach($department->students as $student)
                            <li class="flex items-center justify-between p-2 border rounded">
                                <div>
                                    <div class="font-medium">{{ $student->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $student->email ?? '-' }}</div>
                                </div>
                                <div>
                                    <a href="{{ route('superadmin.students.show', $student->id) }}" class="text-sm text-blue-600 hover:underline">View</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div>
                <h3 class="font-semibold mb-2">Research Projects</h3>
                @if($department->researchProjects->isEmpty())
                    <p class="text-sm text-gray-500">No research projects.</p>
                @else
                    <ul class="space-y-2">
                        @foreach($department->researchProjects as $project)
                            <li class="p-2 border rounded">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-medium">{{ $project->title ?? Str::limit($project->topic ?? 'Untitled', 60) }}</div>
                                        <div class="text-xs text-gray-500">Lead: {{ optional($project->teacher)->name ?? 'N/A' }}</div>
                                    </div>
                                    <div>
                                        <a href="{{ route('superadmin.research.show', $project->id) }}" class="text-sm text-blue-600 hover:underline">View</a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('superadmin.departments.page') }}" class="inline-block px-4 py-2 bg-gray-100 rounded">Back</a>
            <a href="{{ route('superadmin.departments.edit', $department->id) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded">Edit</a>
        </div>
    </div>
</div>
@endsection
