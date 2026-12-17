@extends('backend.admin.layouts.master')

@section('page-title','Edit Teacher')
@section('page-description','Update teacher details')

@section('content')
    <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="{{ old('name', $teacher->name) }}" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Email</label>
            <input name="email" value="{{ old('email', $teacher->email) }}" type="email" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
            <button class="px-4 py-2 bg-secondary text-white rounded">Update Teacher</button>
            <a href="{{ route('admin.teachers.index') }}" class="ml-2 text-sm text-primary">Cancel</a>
        </div>
    </form>
@endsection
