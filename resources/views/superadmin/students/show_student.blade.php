@extends('backend.master')

@section('title', 'Student Details')
@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">{{ $student->name }}</h2>

        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Department:</strong> {{ $student->department->name ?? 'N/A' }}</p>
        <p><strong>GPA:</strong> {{ $student->gpa ?? 'N/A' }}</p>
        <p><strong>Specialization:</strong> {{ $student->specialization ?? 'N/A' }}</p>

        <div class="mt-6">
            <a href="{{ route('superadmin.students.page') }}" class="inline-block px-4 py-2 bg-gray-100 rounded">Back</a>
            <a href="{{ route('superadmin.students.edit', $student->id) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded">Edit</a>
        </div>
    </div>
</div>
@endsection
