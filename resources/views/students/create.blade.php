@extends('layouts.layout1')

@section('title', 'ថែមទិន្នន័យនិស្សិតថ្មី')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="full_name_text" class="form-label">Full Name</label>
            <input
                type="text"
                name="full_name"
                value="{{ old('full_name') }}"
                placeholder="Enter Full Name"
                class="form-control @error('full_name') is-invalid @enderror"
                id="full_name_text"
                required
            >
            @error('full_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image_file" class="form-label">Image</label>
            <input
                type="file"
                name="image"
                accept="image/*"
                class="form-control @error('image') is-invalid @enderror"
                id="image_file"
                onchange="previewCreateImage(event)"
            >
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="mt-2">
                <img
                    id="create_image_preview"
                    src="#"
                    alt="Preview"
                    style="display: none; width: 100px; height: 100px; object-fit: cover; border-radius: 6px;"
                >
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>

    <script>
        function previewCreateImage(event) {
            const input = event.target;
            const preview = document.getElementById('create_image_preview');
            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
                preview.style.display = 'block';
            }
        }
    </script>
@endsection