@extends('backend.master')

@section('title', 'Create Department')
@section('content')
<div class="py-6">
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Create Department</h1>
        <form method="POST" action="{{ route('superadmin.departments.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-medium">Admin</label>
                <select name="admin_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Admin</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Description</label>
                <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Image</label>
                <input type="file" name="image" accept="image/*" class="w-full">
                <p class="text-xs text-gray-500 mt-1">Optional: upload a department image (JPEG, PNG, GIF).</p>
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Create Department</button>
        </form>
    </div>
</div>
@endsection
