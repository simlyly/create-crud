@extends('layouts.layout1')
@section('title', 'បញ្ជីនិស្សិត')

@section('content')
    <a href="{{ route('students.create') }}" class="btn btn-info mb-3">Add Student</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $s)
                @php
                    $cleanPath = $s->image ? ltrim($s->image, '/') : null;
                    $hasStorageFile = $cleanPath && file_exists(public_path('storage/' . $cleanPath));
                    $imgUrl = $hasStorageFile
                        ? asset('storage/' . $cleanPath)
                        : asset('storage/image.png');
                @endphp
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->full_name }}</td>
                    <td>
                        <img
                            src="{{ $imgUrl }}"
                            alt="{{ $s->full_name }}"
                            width="48"
                            height="48"
                            class="rounded"
                            style="object-fit: cover;"
                        >
                    </td>
                    <td>
                        <a href="{{ route('students.edit', $s->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('students.destroy', $s->id) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm btn-delete" type="submit" onclick="return confirm('លុបទិន្នន័យនេះមែនទេ?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $students->links('pagination::bootstrap-5') }}
    </div>
@endsection