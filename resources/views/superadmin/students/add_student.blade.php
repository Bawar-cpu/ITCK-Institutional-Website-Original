@extends('backend.master')

@section('title', 'Create Student')

@section('content')
<header class="bg-white shadow-sm mb-6">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-800">Create Student</h1>
        <a href="{{ route('superadmin.students.index') }}" class="text-sm text-gray-600 hover:underline">
            ← Back to Students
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

        <form method="POST" action="{{ route('superadmin.students.store') }}" enctype="multipart/form-data" novalidate>
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" required
                       value="{{ old('name') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200"
                       placeholder="Full name">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input id="email" name="email" type="email" required
                       value="{{ old('email') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200"
                       placeholder="email@example.com">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Achievement -->
            <div class="mb-4">
                <label for="achivment" class="block text-sm font-medium text-gray-700 mb-1">Achievement</label>
                <input id="achivment" name="achivment" type="text"
                       value="{{ old('achivment') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200"
                       placeholder="Key achievements (comma separated)">
                @error('achivment') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Department -->
            <div class="mb-4">
                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select id="department_id" name="department_id" class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200">
                    <option value="">— Select Department —</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ (string) old('department_id') === (string) $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- GPA -->
            <div class="mb-4">
                <label for="gpa" class="block text-sm font-medium text-gray-700 mb-1">GPA</label>
                <input id="gpa" name="gpa" type="number" step="0.01" min="0" max="4"
                       value="{{ old('gpa') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200"
                       placeholder="e.g. 3.50">
                @error('gpa') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Hire Date -->
            <div class="mb-4">
                <label for="Hire_date" class="block text-sm font-medium text-gray-700 mb-1">Hire Date</label>
                <input id="Hire_date" name="Hire_date" type="date"
                       value="{{ old('Hire_date') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200">
                @error('Hire_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Specialization -->
            <div class="mb-4">
                <label for="specialization" class="block text-sm font-medium text-gray-700 mb-1">Specialization</label>
                <input id="specialization" name="specialization" type="text"
                       value="{{ old('specialization') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200"
                       placeholder="Major or focus area">
                @error('specialization') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Status -->
            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status" class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200">
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="graduated" {{ old('status') === 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="exchange" {{ old('status') === 'exchange' ? 'selected' : '' }}>Exchange</option>
                </select>
                @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Profile Image -->
            <div class="mb-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Profile Image</label>
                <input id="image" name="image" type="file" accept="image/*"
                       class="w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring-indigo-200">
                <p class="mt-1 text-xs text-gray-500">Max file size: 2MB. JPG/PNG preferred.</p>
                @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between space-x-3">
                <div class="flex items-center space-x-3">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm text-sm font-medium transition">
                        Create Student
                    </button>

                    <a href="{{ route('superadmin.students.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md text-sm transition">
                        Cancel
                    </a>
                </div>

                <div class="text-sm text-gray-500">
                    Tip: required fields are marked with <span class="text-red-500">*</span>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
