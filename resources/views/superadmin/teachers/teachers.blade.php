@extends('backend.master')

@section('title', 'Teachers')
@section('content')
<div class="py-6">
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 max-w-5xl mx-auto" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Teachers</h1>
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead>
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Department</th>
                    <th class="px-4 py-2">Designation</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teachers as $teacher)
                <tr>
                    <td class="px-4 py-2">{{ $teacher->name }}</td>
                    <td class="px-4 py-2">{{ $teacher->email }}</td>
                    <td class="px-4 py-2">{{ $teacher->department->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2">{{ $teacher->designation }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('superadmin.teachers.edit', $teacher->id) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('superadmin.teachers.destroy', $teacher->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure you want to delete this teacher?')">Delete</button>
                        </form>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
