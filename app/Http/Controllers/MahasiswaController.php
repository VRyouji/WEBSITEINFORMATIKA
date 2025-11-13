<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // index view
    public function index()
    {
        // ambil db table mahasiswa
        // select * from mahasiswa
        $mahasiswa = DB::table('mahasiswa')->paginate(10);

        // UBAH: Kirim var $mahasiswa ke view mahasiswa
        return view('admin.mahasiswa.index', ['mahasiswa' => $mahasiswa]);
    }

    // add/tambah
    public function tambah()
    {
        // UBAH: manggil view tambah mahasiswa
        return view('admin.mahasiswa.tambah');
    }

    // simpan / store
    public function store(Request $request)
    {
        // UBAH: insert data ke tabel mahasiswa
        DB::table('mahasiswa')->insert(
            [
                // Sesuaikan dengan name="" di form tambah mahasiswa
                'nim' => $request->nim,
                'mahasiswa_nama' => $request->mahasiswa_nama,
                'jurusan' => $request->jurusan,
                'angkatan' => $request->angkatan,
                'mahasiswa_alamat' => $request->mahasiswa_alamat
            ]

        );
        // UBAH: alihkan ke /mahasiswa
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil disimpan');
    }

    // form edit
    public function edit($id)
    {
        // UBAH: ambil data dari tabel mahasiswa
        // SELECT * FROM mahasiswa
        // WHERE 'mahasiswa_id' = '1'
        $mahasiswa = DB::table('mahasiswa')->where('mahasiswa_id', $id)->first();

        // UBAH: kirim $mahasiswa ke view edit mahasiswa
        return view('admin.mahasiswa.edit', ['mahasiswa' => $mahasiswa]);
    }

    // update table mahasiswa
    public function update(Request $request, $id)
    {
        // UBAH: validasi data untuk mahasiswa
        $request->validate(
            [
                // Sesuaikan dengan name="" di form edit mahasiswa
                'nim' => 'required|string|max:15',
                'mahasiswa_nama' => 'required|string|max:255',
                'jurusan' => 'required|string|max:100',
                'angkatan' => 'required|integer|min:2000', // Asumsi angkatan min 2000
                'mahasiswa_alamat' => 'required|string|max:1000'
            ]
        );
        
        // UBAH: update ke data mahasiswa
        DB::table('mahasiswa')->where('mahasiswa_id', $id)->update(
            [
                //form input data
                'nim' => $request->nim,
                'mahasiswa_nama' => $request->mahasiswa_nama,
                'jurusan' => $request->jurusan,
                'angkatan' => $request->angkatan,
                'mahasiswa_alamat' => $request->mahasiswa_alamat
            ]
        );

        // UBAH: redirect ke halaman mahasiswa
        return redirect('/mahasiswa')->with('success', 'Selamat data mahasiswa anda berhasil diupdate');
    }

    // hapus
    public function hapus($id)
    {

        // UBAH: hapus dari tabel mahasiswa
        DB::table('mahasiswa')->where('mahasiswa_id', $id)->delete();

        // UBAH: alih ke halaman mahasiswa
        return redirect('/mahasiswa')->with('success', 'Selamat data mahasiswa anda berhasil dihapus');
    }
}