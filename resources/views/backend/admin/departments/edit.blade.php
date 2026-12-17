@extends('backend.admin.layouts.master')

@section('page-title','Edit Department')
@section('page-description','Update department details')

@section('content')
    <form action="{{ route('admin.departments.update', $department) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="{{ old('name', $department->name) }}" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Code</label>
            <input name="code" value="{{ old('code', $department->code) }}" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
            <button class="px-4 py-2 bg-secondary text-white rounded">Update Department</button>
            <a href="{{ route('admin.departments.index') }}" class="ml-2 text-sm text-primary">Cancel</a>
        </div>
    </form>
@endsection
