@extends('backend.master')

@section('title', 'Research Projects')

@section('content')

<div class="py-6">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Research Projects</h1>
      <a href="{{ route('superadmin.research.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">+ Add Research</a>
    </div>

    @if(session('success'))
      <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teacher</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-4 py-3"></th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @forelse($researches as $r)
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-3">
                <div class="text-sm font-medium text-gray-900">{{ Str::limit($r->title, 80) }}</div>
                <div class="text-xs text-gray-500">{{ optional($r->department)->name ?? '—' }}</div>
              </td>
              <td class="px-4 py-3 text-sm text-gray-700">{{ optional($r->department)->name ?? '—' }}</td>
              <td class="px-4 py-3 text-sm text-gray-700">{{ optional($r->teacher)->name ?? '—' }}</td>
              <td class="px-4 py-3 text-sm text-gray-700">{{ $r->research_type }}</td>
              <td class="px-4 py-3 text-sm">
                @if($r->status === 'Ongoing')
                  <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-800 text-xs">{{ $r->status }}</span>
                @elseif($r->status === 'Completed')
                  <span class="px-2 py-1 rounded bg-green-100 text-green-800 text-xs">{{ $r->status }}</span>
                @else
                  <span class="px-2 py-1 rounded bg-blue-100 text-blue-800 text-xs">{{ $r->status }}</span>
                @endif
              </td>
              <td class="px-4 py-3 text-right space-x-2">
                <a href="{{ route('superadmin.research.show', $r->id) }}" class="text-blue-600 hover:underline">View</a>
                <a href="{{ route('superadmin.research.edit', $r->id) }}" class="text-indigo-600 hover:underline">Edit</a>
                <form action="{{ route('superadmin.research.destroy', $r->id) }}" method="POST" class="inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" onclick="return confirm('Delete this research project?')" class="text-red-600 hover:underline">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-4 py-6 text-center text-gray-500">No research projects found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $researches->links() }}
    </div>
  </div>
</div>

@endsection
