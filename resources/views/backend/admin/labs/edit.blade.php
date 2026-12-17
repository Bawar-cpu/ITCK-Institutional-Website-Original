@extends('backend.admin.layouts.master')

@section('page-title','Edit Lab')
@section('page-description','Update lab details')

@section('content')
    <form action="{{ route('admin.labs.update', $lab) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium">Department</label>
            <select name="department_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Department --</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ old('department_id', $lab->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Head Teacher</label>
            <select name="head_teacher_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Select Head Teacher --</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ old('head_teacher_id', $lab->head_teacher_id) == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="{{ old('name', $lab->name) }}" required class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium">Location</label>
            <input name="location" value="{{ old('location', $lab->location) }}" class="w-full border rounded px-3 py-2" />
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $lab->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Image</label>
            <div class="mb-2">
                @php
                    $existing = null;
                    if ($lab->image) {
                        $publicPath = public_path('storage/'.$lab->image);
                        if (file_exists($publicPath)) {
                            $existing = asset('storage/'.$lab->image);
                        } else {
                            $existing = route('files.show', ['path' => $lab->image]);
                        }
                    }
                @endphp
                <img id="image-preview" src="{{ $existing ?? '' }}" alt="lab image" class="w-40 h-28 object-cover rounded shadow-sm" style="{{ $existing ? '' : 'display:none;' }}">
            </div>
            <input id="image-input" type="file" name="image" accept="image/*" class="w-full" />
        </div>

        <div>
            <button class="px-4 py-2 bg-secondary text-white rounded">Update Lab</button>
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
                        if (preview) { preview.style.display = 'none'; preview.src = ''; }
                        return;
                    }
                    const url = URL.createObjectURL(file);
                    if (preview) {
                        preview.src = url;
                        preview.style.display = 'block';
                    }
                });
            })();
        </script>
    @endpush
@endsection
