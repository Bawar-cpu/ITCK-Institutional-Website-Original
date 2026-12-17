@extends('backend.admin.layouts.master')

@section('title', 'Departments')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Departments</h1>
        <a href="{{ route('admin.departments.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Department</a>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full divide-y">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Code</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($departments as $department)
                    <tr>
                        <td class="px-4 py-2">{{ $department->id }}</td>
                        <td class="px-4 py-2">{{ $department->name }}</td>
                        <td class="px-4 py-2">{{ $department->code }}</td>
                        <td class="px-4 py-2 flex items-center gap-3">
                            <a href="{{ route('admin.departments.edit', $department) }}" class="text-indigo-600">Edit</a>
                            <form id="delete-form-department-{{ $department->id }}" action="{{ route('admin.departments.destroy', $department) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                            <button type="button" data-action="{{ route('admin.departments.destroy', $department) }}" data-name="{{ $department->name }}" data-form="delete-form-department-{{ $department->id }}" @click="$root.openModal($el.dataset.action, $el.dataset.name, $el.dataset.form)" class="text-red-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">No departments yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $departments->links() }}</div>
@endsection
