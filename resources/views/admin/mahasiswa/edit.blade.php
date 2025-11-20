@extends ('layout.layout_admin.layout_1')

@section('admin_content')
<div class="container mt-4">
    <h3>Edit Data Mahasiswa</h3>
    <hr>

    <form action="/mahasiswa/update/{{ $mahasiswa->nim }}" method="POST">
        @csrf

        <!-- NIM tidak bisa diubah -->
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $mahasiswa->nama }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input type="text" name="jurusan" class="form-control" value="{{ $mahasiswa->jurusan }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Angkatan</label>
            <input type="number" name="angkatan" class="form-control" value="{{ $mahasiswa->angkatan }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="L" {{ $mahasiswa->gender == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                <option value="P" {{ $mahasiswa->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/mahasiswa" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
