@extends('backend.admin.layouts.master')

@section('page-title','Edit Student')
@section('page-description','Update student details')

@section('content')
    <form action="{{ route('admin.students.update', $student) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="{{ old('name', $student->name) }}" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Email</label>
            <input name="email" value="{{ old('email', $student->email) }}" type="email" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
            <button class="px-4 py-2 bg-secondary text-white rounded">Update Student</button>
            <a href="{{ route('admin.students.index') }}" class="ml-2 text-sm text-primary">Cancel</a>
        </div>
    </form>
@endsection
