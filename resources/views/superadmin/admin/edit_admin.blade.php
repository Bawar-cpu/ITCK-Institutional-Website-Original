@extends('backend.master')

@section('title', 'Edit Admin')
@section('content')
<div class="py-6">
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Admin</h1>

        <form method="POST" action="{{ route('superadmin.admins.update', $admin->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1 font-medium">Super Admin</label>
                <select name="super_admin_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Super Admin</option>
                    @foreach($superAdmins as $superAdmin)
                        <option value="{{ $superAdmin->id }}" {{ $admin->super_admin_id == $superAdmin->id ? 'selected' : '' }}>{{ $superAdmin->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" value="{{ $admin->name }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" value="{{ $admin->email }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Password (leave blank to keep current)</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium">Phone</label>
                <input type="text" name="phone" value="{{ $admin->phone }}" class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update Admin</button>
        </form>
    </div>
</div>
@endsection
