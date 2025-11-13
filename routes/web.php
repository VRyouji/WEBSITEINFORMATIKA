<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
// 1. TAMBAHKAN INI
use App\Http\Controllers\MahasiswaController;


// BERANDA
Route::get('/', function () {
    return view('Beranda.beranda');//beranda.blade.php
});

// PROFIL
Route::get('/profil', function () {
    return view('profil.profil');
});

// MAHASISWA (STATIS)
// 2. KOMENTARI ATAU HAPUS RUTE INI (KARENA AKAN DIGANTI OLEH CONTROLLER)
/*
Route::get('/mahasiswa', function () {
    return view('mahasiswa.mhs');
});
*/

// RISET
Route::get('/riset', function () {
    return view('riset.riset');
});

// LAINNYA
Route::get('/lain', function () {
    return view('lain_lainnya.lain');
});

// PENDIDIKAN
Route::get('/pendidikan', function () {
    return view('pendidikan.pendidikan');
});





// ADMIN
Route::get('/admin', function () {
    return view('admin.beranda.index');
});

// PEGAWAI
Route::get('/pegawai',[PegawaiController::class, 'index']);
Route::get('/pegawai/tambah',[PegawaiController::class, 'tambah']);
Route::post('/pegawai/store',[PegawaiController::class, 'store']);
Route::get('/pegawai/edit/{id}',[PegawaiController::class, 'edit']);
Route::post('/pegawai/update/{id}',[PegawaiController::class, 'update']);
Route::get('/pegawai/hapus/{id}',[PegawaiController::class, 'hapus']);
Route::post('/pegawai/cari/',[PegawaiController::class, 'cari']);


// 3. TAMBAHKAN SEMUA RUTE MAHASISWA (Salin dari Pegawai)
Route::get('/mahasiswa',[MahasiswaController::class, 'index']);
Route::get('/mahasiswa/tambah',[MahasiswaController::class, 'tambah']);
Route::post('/mahasiswa/store',[MahasiswaController::class, 'store']);
Route::get('/mahasiswa/edit/{id}',[MahasiswaController::class, 'edit']);
Route::post('/mahasiswa/update/{id}',[MahasiswaController::class, 'update']);
Route::get('/mahasiswa/hapus/{id}',[MahasiswaController::class, 'hapus']);