@extends('backend.master')

@section('title', 'Create Admin')
@section('content')
<div class="py-6">
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Create Admin</h1>
        <form method="POST" action="{{ route('superadmin.admins.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-medium">Super Admin</label>
                <select name="super_admin_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Super Admin</option>
                    @foreach($superAdmins as $superAdmin)
                        <option value="{{ $superAdmin->id }}">{{ $superAdmin->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Create Admin</button>
        </form>
    </div>
</div>
@endsection
