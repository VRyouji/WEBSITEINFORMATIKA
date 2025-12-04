<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ProductController; 
use App\Http\Controllers\ActivitiesController;

Route::get('/beranda', function () {
    return view('beranda.beranda');
});

Route::get('/', function () {
    return view('beranda.beranda');
});

Route::get('/profil', function () {
    return view('profil.profil');
});

Route::get('/pendidikan', function () {
    return view('pendidikan.pendidikan');
});

Route::get('/riset', function () {
    return view('riset.riset');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/lain_lainya', function () {
    return view('lain_lainya.lain');
});

Route::get('/admin', function () {
    return view('admin.beranda.index');
});

//pegawai
Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/pegawai/tambah', [PegawaiController::class, 'tambah']);
Route::post('/pegawai/store', [PegawaiController::class, 'store']);
Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit']);
Route::post('/pegawai/update/{id}', [PegawaiController::class, 'update']);
Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'hapus']);
Route::post('/pegawai/cari/{id}', [PegawaiController::class, 'pencarian']);
Route::post('/pegawai/cari/', [PegawaiController::class, 'pencarian']);

//mahasiswa


//mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'tambah']);
Route::post('/mahasiswa/store', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/edit/{nim}', [MahasiswaController::class, 'edit']);
Route::post('/mahasiswa/update/{nim}', [MahasiswaController::class, 'update']);
Route::get('/mahasiswa/hapus/{nim}', [MahasiswaController::class, 'hapus']);
Route::post('/mahasiswa/cari', [MahasiswaController::class, 'cari']);


//user
Route::get('/daftar', [AuthController::class, 'registationform']);
Route::post('/daftar', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'loginform']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// url file
Route::get('/upload', [FileController::class, 'index']);
Route::post('/upload', [FileController::class, 'store']);
Route::delete('/upload/{id}', [FileController::class, 'destroy'])->name('upload.destroy');

// produk
Route::resource('products', ProductController::class);

// activities
Route::resource('activities', ActivitiesController::class);