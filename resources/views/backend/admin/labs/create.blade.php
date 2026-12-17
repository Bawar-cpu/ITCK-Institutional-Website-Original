@extends('backend.admin.layouts.master')

@section('page-title','Add Lab')
@section('page-description','Create a new lab')

@section('content')
    <form action="{{ route('admin.labs.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium">Department</label>
            <select name="department_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Department --</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Head Teacher</label>
            <select name="head_teacher_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Head Teacher --</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ old('head_teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Location</label>
            <input name="location" value="{{ old('location') }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Image</label>
            <div class="mb-2">
                <img id="image-preview" src="{{ asset('images/default-student.PNG') }}" class="w-40 h-28 object-cover rounded shadow-sm" alt="preview" style="display: none;" />
            </div>
            <input id="image-input" type="file" name="image" accept="image/*" class="w-full" />
        </div>

        <div>
            <button class="px-4 py-2 bg-secondary text-white rounded">Create Lab</button>
            <a href="{{ route('admin.labs.index') }}" class="ml-2 text-sm text-primary">Cancel</a>
        </div>
    </form>
    @push('scripts')
        <script>
            (function(){
                const input = document.getElementById('image-input');
                const preview = document.getElementById('image-preview');
                input.addEventListener('change', function(e){
                    const file = this.files && this.files[0];
                    if (!file) {
                        preview.style.display = 'none';
                        preview.src = '';
                        return;
                    }
                    const url = URL.createObjectURL(file);
                    preview.src = url;
                    preview.style.display = 'block';
                });
            })();
        </script>
    @endpush
@endsection
