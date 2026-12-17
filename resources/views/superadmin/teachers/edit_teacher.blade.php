@extends('backend.master')

@section('title', 'Edit Teacher')
@section('content')
<div class="py-6">
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Teacher</h1>
        <form method="POST" action="{{ route('superadmin.teachers.update', $teacher->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block mb-1 font-medium">Department</label>
                <select name="department_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ (string) old('department_id', (string)$teacher->department_id) === (string) $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Admin</label>
                <select name="admin_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Admin</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}" {{ (string) old('admin_id', (string)$teacher->admin_id) === (string) $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ old('name', $teacher->name) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ old('email', $teacher->email) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-3 py-2" value="{{ old('phone', $teacher->phone) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Designation</label>
                <input type="text" name="designation" class="w-full border rounded px-3 py-2" value="{{ old('designation', $teacher->designation) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Specialization</label>
                <input type="text" name="specialization" class="w-full border rounded px-3 py-2" value="{{ old('specialization', $teacher->specialization) }}">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Profile Photo</label>
                <input type="file" name="profile_photo" class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update Teacher</button>
        </form>
    </div>
</div>
@endsection
