<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // TAMPILKAN SEMUA DATA
    public function index()
    {
        $mahasiswa = DB::table('mahasiswa')->paginate(10);

        return view('admin.mahasiswa.index', [
            'mahasiswa' => $mahasiswa
        ]);
    }

    // FORM TAMBAH
    public function tambah()
    {
        return view('admin.mahasiswa.tambah');
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        DB::table('mahasiswa')->insert([
            'nim'      => $request->nim,
            'nama'     => $request->nama,
            'jurusan'  => $request->jurusan,
            'angkatan' => $request->angkatan,
            'gender'   => $request->gender
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // FORM EDIT
    public function edit($nim)
    {
        $mahasiswa = DB::table('mahasiswa')->where('nim', $nim)->first();

        return view('admin.mahasiswa.edit', [
            'mahasiswa' => $mahasiswa
        ]);
    }

    // UPDATE DATA
    public function update(Request $request, $nim)
    {
        DB::table('mahasiswa')->where('nim', $nim)->update([
            'nama'     => $request->nama,
            'jurusan'  => $request->jurusan,
            'angkatan' => $request->angkatan,
            'gender'   => $request->gender
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // HAPUS DATA
    public function hapus($nim)
    {
        DB::table('mahasiswa')->where('nim', $nim)->delete();

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    // FITUR PENCARIAN
    public function cari(Request $request)
    {
        $cari = $request->txt_cari;

        $mahasiswa = DB::table('mahasiswa')
            ->where('nama', 'like', '%' . $cari . '%')
            ->orWhere('jurusan', 'like', '%' . $cari . '%')
            ->orWhere('angkatan', 'like', '%' . $cari . '%')
            ->paginate(10);

        $mahasiswa->appends($request->all());

        return view('admin.mahasiswa.index', [
            'mahasiswa' => $mahasiswa
        ]);
    }
}
