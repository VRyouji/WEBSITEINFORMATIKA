<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class FileController extends Controller
{
    public function index()
    {
        $files = DB::table('files')->get();
        return view('admin.upload.index', compact('files'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf,jpg,png,jpeg,doc,docx|max:2048'
        ]);

        $file = $request->file('file');
        $namaFile = $file->getClientOriginalName();
        $path = $file->storeAs('upload', $namaFile, 'public');

        DB::table('files')->insert([
            'name' => $namaFile,
            'path' => $path
        ]);

        return redirect('/uploadfile')->with('success', 'File berhasil di-upload!');
    }

    public function edit($id)
    {
        $file = DB::table('files')->where('id', $id)->first();
        return view('admin.upload.edit', compact('file'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'file' => 'nullable|mimes:pdf,jpg,png,jpeg,doc,docx|max:2048'
        ]);

        $oldFile = DB::table('files')->where('id', $id)->first();

        // Jika ada file baru
        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($oldFile->path);

            $file = $request->file('file');
            $namaFile = $file->getClientOriginalName();
            $path = $file->storeAs('upload', $namaFile, 'public');

            DB::table('files')->where('id', $id)->update([
                'name' => $namaFile,
                'path' => $path,
                'updated_at' => now()
            ]);
        }

        return redirect('/uploadfile')->with('success', 'File berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $file = DB::table('files')->where('id', $id)->first();

        Storage::disk('public')->delete($file->path);

        DB::table('files')->where('id', $id)->delete();

        return redirect('/uploadfile')->with('success', 'File berhasil dihapus!');
    }
}
