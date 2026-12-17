@extends('backend.master')

@section('title', 'Edit Department')

@section('content')
<header class="bg-white shadow-sm mb-6">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-800">Edit Department</h1>
        <a href="{{ route('superadmin.departments.page') }}" class="text-sm text-gray-600 hover:underline">
            ← Back to Departments
        </a>
    </div>
</header>

<div class="py-6">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
        @if(session('success'))
            <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Use proper update route (pass $department->id). If your route signature differs, adjust accordingly. -->
        <form method="POST" action="{{ route('superadmin.departments.update', $department->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Admin -->
            <div class="mb-4">
                <label for="admin_id" class="block text-sm font-medium text-gray-700 mb-1">Admin</label>
                <select id="admin_id" name="admin_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-200">
                    <option value="">— Select Admin —</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}"
                            {{ (string) old('admin_id', optional($department->admin)->id) === (string) $admin->id ? 'selected' : '' }}>
                            {{ $admin->name }}
                        </option>
                    @endforeach
                </select>
                @error('admin_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input id="name" name="name" type="text"
                       value="{{ old('name', $department->name) }}"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200"
                       placeholder="Department name">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="5"
                          class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200"
                          placeholder="Short description about this department">{{ old('description', $department->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Department Image</label>
                @if($department->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $department->image) }}" alt="{{ $department->name }}" class="w-40 h-24 object-cover rounded">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full">
                <p class="text-xs text-gray-500 mt-1">Upload a new image to replace the current one.</p>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between space-x-3">
                <div class="flex items-center space-x-3">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm text-sm font-medium transition">
                        Save Changes
                    </button>

                    <a href="{{ route('superadmin.departments.page') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md text-sm transition">
                        Cancel
                    </a>
                </div>

                <div class="text-sm text-gray-500">
                    Last updated:
                    <span class="font-medium text-gray-700">
                        {{ optional($department->updated_at)->format('M d, Y') ?? '—' }}
                    </span>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
