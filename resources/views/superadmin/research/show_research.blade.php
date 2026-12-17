@extends('backend.master')

@section('title', 'Research Details')
@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-xl font-semibold mb-2">{{ $research->title ?? 'Research Project' }}</h2>
                <div class="text-sm text-gray-500 mb-3">Department: {{ optional($research->department)->name ?? '—' }} • Teacher: {{ optional($research->teacher)->name ?? '—' }}</div>
            </div>
            <div class="text-right">
                <a href="{{ route('superadmin.research.edit', $research->id) }}" class="inline-block px-3 py-2 bg-indigo-600 text-white rounded">Edit</a>
            </div>
        </div>

        <div class="mt-4 text-gray-700">
            {!! nl2br(e($research->description ?? 'No description provided.')) !!}
        </div>

        @if($research->file_path)
            <div class="mt-4">
                <a href="{{ asset('storage/' . $research->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Download attached file</a>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('superadmin.research.index') }}" class="inline-block px-4 py-2 bg-gray-100 rounded">Back</a>
        </div>
    </div>
</div>
@endsection
