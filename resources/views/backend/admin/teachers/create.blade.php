@extends('backend.admin.layouts.master')

@section('title', 'Add Teacher')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Add Teacher</h1>

    <form action="{{ route('admin.teachers.store') }}" method="POST" class="bg-white p-4 rounded shadow max-w-md">
        @csrf
        <div class="mb-3">
            <label class="block text-sm text-gray-700">Name</label>
            <input name="name" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-3">
            <label class="block text-sm text-gray-700">Email</label>
            <input name="email" type="email" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
        </div>
    </form>
@endsection
