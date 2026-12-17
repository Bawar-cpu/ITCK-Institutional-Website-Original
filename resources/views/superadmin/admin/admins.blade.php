@extends('backend.master')

@section('title', 'Admins')

@section('content')

<!-- Header -->
<header class="bg-white shadow-sm mb-6">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Admins</h1>
        <a href="{{ route('superadmin.add_admin.page') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            + Add New Admin
        </a>
    </div>
</header>

<div class="py-6">

    <!-- Success Message -->
    @if (session()->has('success'))
        <div class="max-w-6xl mx-auto mb-6">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 font-semibold">Photo</th>
                    <th class="py-3 px-4 font-semibold">Name</th>
                    <th class="py-3 px-4 font-semibold">Email</th>
                    <th class="py-3 px-4 font-semibold">Role</th>
                    <th class="py-3 px-4 font-semibold text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="text-gray-800">
                @foreach($admins as $admin)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-4">
                            @if(!empty($admin->profile_photo))
                                <img src="{{ asset('storage/' . ltrim($admin->profile_photo, '/')) }}" alt="{{ $admin->name }}" class="w-10 h-10 rounded-full object-cover mx-auto">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center mx-auto">
                                    {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-4">{{ $admin->name }}</td>
                        <td class="py-3 px-4">{{ $admin->email }}</td>
                        <td class="py-3 px-4">
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">
                                {{ $admin->role ?? 'Admin' }}
                            </span>
                        </td>

                        <td class="py-3 px-4 text-center space-x-3">

                            <!-- Edit Button -->
                            <a href="{{ route('superadmin.admins.edit', $admin->id) }}"
                               class="text-blue-600 hover:text-blue-800 font-medium transition">
                                Edit
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('superadmin.admins.destroy', $admin->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this admin?')"
                                        class="text-red-600 hover:text-red-800 font-medium transition">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection

