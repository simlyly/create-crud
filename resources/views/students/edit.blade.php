@extends('layouts.layout1')
@section('title', 'កែប្រែទិន្នន័យនិស្សិត')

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

  <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="full_name_text" class="form-label">Full Name</label>
      <input
        type="text"
        value="{{ old('full_name', $student->full_name) }}"
        name="full_name"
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
      <label class="form-label d-block">Current Image:</label>
      @php
        $cleanPath = $student->image ? ltrim($student->image, '/') : null;
        $hasStorageFile = $cleanPath && file_exists(public_path('storage/' . $cleanPath));
        $currentImg = $hasStorageFile
          ? asset('storage/' . $cleanPath)
          : asset('storage/image.png');
      @endphp
      <img
        src="{{ $currentImg }}"
        alt="{{ $student->full_name }}"
        width="200"
        height="200"
        class="rounded"
        style="object-fit: cover;"
      >
    </div>

    <div class="mb-3">
      <label for="image_file" class="form-label">Upload New Image:</label>
      <input
        type="file"
        name="image"
        id="image_file"
        class="form-control @error('image') is-invalid @enderror"
        accept="image/*"
        onchange="previewEditImage(event)"
      >
      @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror

      <div class="mt-2">
        <img
          id="edit_image_preview"
          src="#"
          alt="Preview"
          style="display: none; width: 150px; height: 150px; object-fit: cover; border-radius: 6px;"
        >
      </div>
    </div>

    <button type="submit" class="btn btn-primary">SAVE</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
  </form>

  <script>
    function previewEditImage(event) {
      const input = event.target;
      const preview = document.getElementById('edit_image_preview');
      if (input.files && input.files[0]) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
      }
    }
  </script>
@endsection