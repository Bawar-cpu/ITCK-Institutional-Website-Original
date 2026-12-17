@extends('backend.admin.layouts.master')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded shadow">
            <div class="text-sm text-gray-500">Teachers</div>
            <div class="text-2xl font-bold">{{ $counts['teachers'] ?? 0 }}</div>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <div class="text-sm text-gray-500">Labs</div>
            <div class="text-2xl font-bold">{{ $counts['labs'] ?? 0 }}</div>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <div class="text-sm text-gray-500">Students</div>
            <div class="text-2xl font-bold">{{ $counts['students'] ?? 0 }}</div>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <div class="text-sm text-gray-500">Departments</div>
            <div class="text-2xl font-bold">{{ $counts['departments'] ?? 0 }}</div>
        </div>
    </div>

    <div class="mt-6">
        <h2 class="text-lg font-semibold mb-2">Quick Actions</h2>
        <div class="space-x-2">
            <a href="{{ route('admin.teachers.create') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded">Add Teacher</a>
            <a href="{{ route('admin.labs.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded">Add Lab</a>
        </div>
    </div>
@endsection
