<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    // index view
    public function index()
    {
        // ambil db table pegawai
        // select * from pegawai
        $pegawai = DB::table('pegawai')->paginate(10);

        return view('admin.pegawai.index', ['pegawai' => $pegawai]);
    }

    // add/tambah
    public function tambah()
    {
        // manggil view tambah
        return view('admin.pegawai.tambah');
    }

    // simpan / store
    public function store(Request $request)
    {
        // insert data 
        DB::table('pegawai')->insert(
            [
                'pegawai_nama' => $request->Nama,
                'pegawai_jabatan' => $request->Jabatan,
                'pegawai_umur' => $request->Umur,
                'pegawai_alamat' => $request->Alamat //gk perlu koma, karna di akhir
            ]

        );
        // alihkan ke view data berhasil disimpan, atau dibalikin ke halaman data pegawai
        return redirect('/pegawai');
    }

    // form edit
    public function edit($id)
    {
        // ambil data dari sql tabel pegawai
        // select * from pegawai where id
        // SELECT * FROM pegawai
        // WHERE 'pegawai_id' = '1'
        $pegawai = DB::table('pegawai')->where('pegawai_id', $id)->first();

        // view --> form
        return view('admin.pegawai.edit', ['pegawai' => $pegawai]);
    }

    // update table pegawai
    public function update(Request $request, $id)
    {
        // validasi data
        $request->validate (
            [
                'Nama' => 'required|string|max:255',
                'Jabatan' => 'required|string|max:255',
                'Umur' => 'required|integer|min:18',
                'Alamat' => 'required|string|max:255'

            ]
        );
        // update ke data pegawai

        // SQL "update pegawai set column 1, where id ?
        DB::table('pegawai')->where('pegawai_id', $id)->update (
            [
                //form input data
                'pegawai_nama' => $request->Nama,
                'pegawai_jabatan' => $request->Jabatan,
                'pegawai_umur' => $request->Umur,
                'pegawai_alamat' => $request->Alamat
            ]
            );

        // redirect ke halaman utama
        return redirect('/pegawai')->with('success', 'Selamat data pegawai anda berhasil diupdate');
    }

    // hapus
    public function hapus($id){

        // ambil data berdasar id
        // sql hapus 'delete from where id'
        DB::table('pegawai')->where('pegawai_id', $id)->delete();

        // alih ke halaman utama
        return redirect('/pegawai')->with('success', 'Selamat data pegawai anda berhasil dihapus');
    }

    // pencarian
    public function cari(Request $request){
        //1 ambil keyword
        $search = $request->input('txt_cari');
        //2 query ke table pegawai
        $pegawai = DB::table('pegawai')->when(
            $search, function($query, $search){
                $query->where('pegawai_nama', 'like', '%'.$search.'%')
                ->orWhere('pegawai_jabatan', 'like', '%'.$search.'%');
            })->paginate(10);
        //3 kalo ada dikembalikan ke view
        return view('admin.pegawai.cari', ['pegawai' => $pegawai]);

    }
    // pdf


}


