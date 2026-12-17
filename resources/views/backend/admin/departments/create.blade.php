@extends('backend.admin.layouts.master')

@section('page-title','Add Department')
@section('page-description','Create a new department')

@section('content')
    <form action="{{ route('admin.departments.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Code</label>
            <input name="code" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
            <button class="px-4 py-2 bg-secondary text-white rounded">Create Department</button>
            <a href="{{ route('admin.departments.index') }}" class="ml-2 text-sm text-primary">Cancel</a>
        </div>
    </form>
@endsection
