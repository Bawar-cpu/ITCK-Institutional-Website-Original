@extends('backend.master')

@section('title', 'Admin Details')
@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Admin Details</h2>

        <div class="space-y-3">
            <div><strong>Name:</strong> {{ $admin->name }}</div>
            <div><strong>Email:</strong> {{ $admin->email }}</div>
            <div><strong>Phone:</strong> {{ $admin->phone ?? 'N/A' }}</div>
            <div><strong>Role:</strong> {{ $admin->role ?? 'Admin' }}</div>
            <div><strong>Super Admin:</strong> {{ $admin->superAdmin->name ?? 'N/A' }}</div>
            <div><strong>Created:</strong> {{ $admin->created_at->toDayDateTimeString() }}</div>
        </div>

        <div class="mt-6">
            <a href="{{ route('superadmin.admins.page') }}" class="inline-block px-4 py-2 bg-gray-100 rounded">Back to list</a>
            <a href="{{ route('superadmin.admins.edit', $admin->id) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded">Edit</a>
        </div>
    </div>
</div>
@endsection
