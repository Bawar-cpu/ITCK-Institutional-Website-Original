@extends('backend.admin.layouts.master')

@section('title', 'Teachers')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Teachers</h1>
        <a href="{{ route('admin.teachers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Teacher</a>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full divide-y">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($teachers as $teacher)
                    <tr>
                        <td class="px-4 py-2">{{ $teacher->id }}</td>
                        <td class="px-4 py-2">{{ $teacher->name }}</td>
                        <td class="px-4 py-2">{{ $teacher->email }}</td>
                        <td class="px-4 py-2 flex items-center gap-3">
                            <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-indigo-600">Edit</a>
                            <form id="delete-form-teacher-{{ $teacher->id }}" action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                            <button type="button" data-action="{{ route('admin.teachers.destroy', $teacher) }}" data-name="{{ $teacher->name }}" data-form="delete-form-teacher-{{ $teacher->id }}" @click="$root.openModal($el.dataset.action, $el.dataset.name, $el.dataset.form)" class="text-red-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">No teachers yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $teachers->links() }}</div>
@endsection
