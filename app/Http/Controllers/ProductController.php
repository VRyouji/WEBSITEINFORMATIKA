<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data produk dari tabel 'products'
        $products = Product::all();

        // Meneruskan data ke View
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan form untuk input data baru
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric',
        ]);

        // 2. Menyimpan data baru
        // Metode 'create' menggunakan data mass-assignment dari $fillable di Model
        Product::create($validatedData);

        // 3. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Variabel $product sudah berisi data produk yang sesuai dari database
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        // Variabel $product sudah berisi data yang akan di-edit
        // Kita kirim data lama ini ke view agar bisa ditampilkan di kolom input
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric',
        ]);

        // 2. Memperbarui data yang sudah ada
        // Metode 'update' juga menggunakan data mass-assignment (sesuai $fillable di Model)
        $product->update($validatedData);

        // 3. Redirect
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Menghapus record dari database
        $product->delete();

        // Redirect kembali ke halaman index
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
