@extends('backend.master')

@section('title', 'Students')

@section('content')

<!-- Header -->
<header class="bg-white shadow-sm mb-6">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Students</h1>
        <a href="{{ route('superadmin.students.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            + Add New Student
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

    <!-- Table -->
    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-3 px-4 font-semibold">Photo</th>
                    <th class="py-3 px-4 font-semibold">Name</th>
                    <th class="py-3 px-4 font-semibold">Email</th>
                    <th class="py-3 px-4 font-semibold">Department</th>
                    <th class="py-3 px-4 font-semibold">GPA</th>
                    <th class="py-3 px-4 font-semibold text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="text-gray-800">
                @foreach($students as $student)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-4">
                            @if($student->image)
                                @php $img = $student->image; @endphp
                                @if (filter_var($img, FILTER_VALIDATE_URL))
                                    <img src="{{ $img }}" alt="{{ $student->name }}" class="w-12 h-12 rounded-full object-cover">
                                @elseif (file_exists(public_path('storage/' . $img)))
                                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $student->name }}" class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <img src="{{ url('files/' . $img) }}" alt="{{ $student->name }}" class="w-12 h-12 rounded-full object-cover">
                                @endif
                            @else
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-400">N/A</div>
                            @endif
                        </td>
                        <td class="py-3 px-4">{{ $student->name }}</td>
                        <td class="py-3 px-4">{{ $student->email }}</td>
                        <td class="py-3 px-4">
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">
                                {{ $student->department->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-sm">
                                {{ $student->gpa ?? '-' }}
                            </span>
                        </td>

                        <td class="py-3 px-4 text-center space-x-3">

                            <!-- Edit Button -->
                            <a href="{{ route('superadmin.students.edit', $student->id) }}"
                               class="text-blue-600 hover:text-blue-800 font-medium transition">
                                Edit
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('superadmin.students.destroy', $student->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this student?')"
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
