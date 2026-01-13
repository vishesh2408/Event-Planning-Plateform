{{-- @extends('layouts.app')

@section('title', 'File Uploads')

@section('content')
<div class="container mx-auto">
    <h2 class="text-2xl font-semibold mb-4">File Upload</h2>

    <form action="{{ route('admin.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700">Upload File</label>
            <input type="file" name="file" class="w-full border px-4 py-2 rounded" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Upload</button>
    </form>
</div>
@endsection --}}





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Uploads</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- inline styles removed; rely on Tailwind utilities in compiled CSS -->
</head>
<body>
    <div class="container">
        <h2 class="text-2xl">File Upload</h2>

        <form action="{{ route('admin.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block">Upload File</label>
                <input type="file" name="file" class="w-full border px-4 py-2 rounded" required>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-opacity-50">Upload</button>
        </form>
    </div>
</body>
</html>

