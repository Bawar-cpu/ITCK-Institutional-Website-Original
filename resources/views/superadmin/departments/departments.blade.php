@extends('backend.master')

@section('title', 'Departments')
@section('content')
<div class="py-6">
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 max-w-5xl mx-auto" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Departments</h1>
            <a href="{{ route('superadmin.add_department.page') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">+ Add Department</a>
        </div>
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead>
                <tr>
                    <th class="px-4 py-2">Photo</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Description</th>
                    <th class="px-4 py-2">Teachers</th>
                    <th class="px-4 py-2">Students</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $department)
                <tr>
                    <td class="px-4 py-2">
                        @if($department->image)
                            <img src="{{ asset('storage/' . $department->image) }}" alt="{{ $department->name }}" class="w-12 h-8 object-cover rounded">
                        @else
                            <div class="w-12 h-8 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-500">No Image</div>
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $department->name }}</td>
                    <td class="px-4 py-2">{{ Str::limit($department->description, 50) }}</td>
                    <td class="px-4 py-2">{{ $department->teachers_count ?? 0 }}</td>
                    <td class="px-4 py-2">{{ $department->students_count ?? 0 }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('superadmin.departments.show', $department->id) }}" class="text-gray-700 hover:underline mr-3">View</a>
                        <a href="{{ route('superadmin.departments.edit', $department->id) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                        <form action="{{ route('superadmin.departments.destroy', $department->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure you want to delete this department?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
