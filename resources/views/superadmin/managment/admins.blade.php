@extends('backend.master')

@section('title', 'All Admins')
@section('content')
<div class="py-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">All Admins</h1>
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead>
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Role</th>
                    <th class="px-4 py-2">Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                <tr>
                    <td class="px-4 py-2">{{ $admin->name }}</td>
                    <td class="px-4 py-2">{{ $admin->email }}</td>
                    <td class="px-4 py-2">{{ $admin->role }}</td>
                    <td class="px-4 py-2">{{ $admin->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
