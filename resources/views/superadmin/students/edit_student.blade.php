@extends('backend.master')

@section('title', 'Edit Student')
@section('content')
<div class="py-6">
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Student</h1>
        <form method="POST" action="{{ route('superadmin.students.update', $student->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ old('name', $student->name) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ old('email', $student->email) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Achievement</label>
                <input type="text" name="achivment" class="w-full border rounded px-3 py-2" value="{{ old('achivment', $student->achivment) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Department</label>
                <select name="department_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ (string) old('department_id', (string)$student->department_id) === (string) $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">GPA</label>
                <input type="number" step="0.01" min="0" max="4" name="gpa" class="w-full border rounded px-3 py-2" value="{{ old('gpa', $student->gpa) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Hire Date</label>
                <input type="date" name="Hire_date" class="w-full border rounded px-3 py-2" value="{{ old('Hire_date', $student->Hire_date) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Specialization</label>
                <input type="text" name="specialization" class="w-full border rounded px-3 py-2" value="{{ old('specialization', $student->specialization) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="Graduated" {{ old('status', $student->status) === 'Graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="Exchange" {{ old('status', $student->status) === 'Exchange' ? 'selected' : '' }}>Exchange</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Profile Image</label>
                <input type="file" name="image" class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update Student</button>
        </form>
    </div>
</div>
@endsection
