@extends('layout.layout_admin.layout_1')

@section('admin_content')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Pegawai</h1>
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary">+ Tambah Pegawai</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped mt-3">
    <thead>
        <tr class="text-center">
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pegawai as $p)
        <tr class="text-center">
            <td>{{ $loop->iteration }}</td>

            <!-- FOTO -->
            <td>
                @if ($p->photo)
                    <img src="{{ asset($p->photo) }}" width="60" height="60"
                        style="object-fit: cover; border-radius: 6px;">
                @else
                    <span class="text-muted">Tidak ada foto</span>
                @endif
            </td>

            <td>{{ $p->nama }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ $p->jabatan }}</td>

            <td>
                <a href="{{ route('pegawai.show', $p->id) }}" class="btn btn-info btn-sm">Lihat</a>
                <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('pegawai.destroy', $p->id) }}"
                    method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
