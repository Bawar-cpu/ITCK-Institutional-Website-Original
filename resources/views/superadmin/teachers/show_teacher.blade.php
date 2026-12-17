@extends('backend.master')

@section('title', 'Teacher Details')
@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">{{ $teacher->name }}</h2>

        <p><strong>Email:</strong> {{ $teacher->email }}</p>
        <p><strong>Department:</strong> {{ $teacher->department->name ?? 'N/A' }}</p>
        <p><strong>Designation:</strong> {{ $teacher->designation ?? 'N/A' }}</p>
        <p><strong>Specialization:</strong> {{ $teacher->specialization ?? 'N/A' }}</p>

        <div class="mt-6">
            <a href="{{ route('superadmin.teachers.page') }}" class="inline-block px-4 py-2 bg-gray-100 rounded">Back</a>
            <a href="{{ route('superadmin.teachers.edit', $teacher->id) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded">Edit</a>
        </div>
    </div>
</div>
@endsection
