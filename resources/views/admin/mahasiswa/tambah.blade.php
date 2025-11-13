@extends('layout.layout_admin.layout_1')

@section('content')
    <div
    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"
        <h1 class="h2">Tambah Data Mahasiswa</h1>
    </div>
<p>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a href="/mahasiswa">
        <button class="btn btn-primary me-md-2" type="button">Kembali</button>
        </a>
    </div>
<p> 

<form action="/mahasiswa/store" method="POST">
    {{ csrf_field() }}

<div class="row mb-3">
    <label for="nim" class="col-sm-2 col-form-label">NIM</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="nim" name="nim" required="required">
    </div>
</div>

<div class="row mb-3">
    <label for="Nama" class="col-sm-2 col-form-label">Nama</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="Nama" name="mahasiswa_nama" required="required">
    </div>
</div>

<div class="row mb-3">
    <label for="Jurusan" class="col-sm-2 col-form-label">Jurusan</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="Jurusan" name="jurusan" required="required">
    </div>
</div>

<div class="row mb-3">
    <label for="Angkatan" class="col-sm-2 col-form-label">Angkatan</label>
    <div class="col-sm-10">
        <input type="number" class="form-control" id="Angkatan" name="angkatan" required="required" placeholder="Contoh: 2022">
    </div>
</div>

<div class="row mb-3">
    <label for="Alamat" class="col-sm-2 col-form-label">Alamat</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="Alamat" name="mahasiswa_alamat" required="required">
    </div>
</div>

    <button type="submit" class="btn btn-danger">Simpan</button>
</form>
</p>

@endsection