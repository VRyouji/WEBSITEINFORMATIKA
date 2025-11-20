@extends ('layout.layout_admin.layout_1')

@section('admin_content')
<div
    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Mahasiswa</h1>
</div>

<!-- alert success -->
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- tombol tambah -->
<div class="d-grid gap-2 d-md-block mb-3">
    <a href="/mahasiswa/tambah">
        <button type="button" class="btn btn-success">
            <i class="bi bi-person-plus"></i> Tambah
        </button>
    </a>
</div>

<!-- form pencarian -->
<div class="mb-3 d-flex justify-content-end">
    <form action="/mahasiswa/cari" method="POST">
        @csrf
        <input type="text" name="txt_cari" placeholder="Cari mahasiswa...">
        <input type="submit" name="cari" value="Cari">
    </form>
</div>

<!-- tabel -->
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">NIM</th>
            <th scope="col">Nama</th>
            <th scope="col">Jurusan</th>
            <th scope="col">Angkatan</th>
            <th scope="col">Gender</th>
            <th scope="col" colspan="2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mahasiswa as $m)
        <tr>
            <th>{{ $m->nim }}</th>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->jurusan }}</td>
            <td>{{ $m->angkatan }}</td>
            <td>{{ $m->gender }}</td>
            
            <!-- tombol edit -->
            <td>
                <a href="/mahasiswa/edit/{{ $m->nim }}">
                    <button type="button" class="btn btn-primary">
                        <i class="bi bi-pencil-fill"></i> Edit
                    </button>
                </a>
            </td>

            <!-- tombol hapus -->
            <td>
                <a href="/mahasiswa/hapus/{{ $m->nim }}"
                   onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                    <button type="button" class="btn btn-danger">
                        <i class="bi bi-trash3-fill"></i> Hapus
                    </button>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- pagination -->
{{ $mahasiswa->links('pagination::Bootstrap-5') }}

@endsection
