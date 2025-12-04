@extends('layout.layout_admin.layout_1')

@section('admin_content')

<h2>Edit File</h2>

<form action="/uploadfile/update/{{ $file->id }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>File Lama:</label><br>
        <a href="{{ asset('storage/'.$file->path) }}" target="_blank">
            {{ $file->name }}
        </a>
    </div>

    <div class="mb-3">
        <label>Upload File Baru (opsional)</label>
        <input type="file" name="file" class="form-control">
    </div>

    <button class="btn btn-success">Update</button>
    <a href="/uploadfile" class="btn btn-secondary">Kembali</a>
</form>

@endsection
