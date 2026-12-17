@extends('backend.master')

@section('title', 'Edit Research')
@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto px-4">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold">Edit Research</h1>
            <a href="{{ route('superadmin.research.index') }}" class="text-sm text-gray-600 hover:underline">← Back to list</a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            @if($errors->any())
                <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('superadmin.research.update', $research->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                        <input name="title" value="{{ old('title', $research->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">{{ old('description', $research->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Department</label>
                            <select name="department_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">
                                <option value="">— Select Department —</option>
                                @foreach($departments as $dep)
                                    <option value="{{ $dep->id }}" {{ old('department_id', $research->department_id) == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Teacher</label>
                            <select name="teacher_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">
                                <option value="">— Select Teacher —</option>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}" {{ old('teacher_id', $research->teacher_id) == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Research Type</label>
                            <select name="research_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">
                                <option value="AI" {{ old('research_type', $research->research_type)=='AI' ? 'selected':'' }}>AI</option>
                                <option value="Machine Learning" {{ old('research_type', $research->research_type)=='Machine Learning' ? 'selected':'' }}>Machine Learning</option>
                                <option value="Data Science" {{ old('research_type', $research->research_type)=='Data Science' ? 'selected':'' }}>Data Science</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2">
                                <option value="Ongoing" {{ old('status', $research->status)=='Ongoing' ? 'selected':'' }}>Ongoing</option>
                                <option value="Completed" {{ old('status', $research->status)=='Completed' ? 'selected':'' }}>Completed</option>
                                <option value="Published" {{ old('status', $research->status)=='Published' ? 'selected':'' }}>Published</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">File (PDF, DOC, ZIP)</label>
                        @if($research->file_path)
                            <div class="mb-2 text-sm">
                                Current file: <a href="{{ asset('storage/' . $research->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Download</a>
                            </div>
                        @endif
                        <input type="file" name="file" class="mt-1 block w-full text-sm text-gray-700">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md">Update Research</button>
                        <a href="{{ route('superadmin.research.index') }}" class="ml-3 text-gray-600">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
