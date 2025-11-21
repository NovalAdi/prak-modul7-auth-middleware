<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    // READ: Menampilkan daftar produk (Dashboard/Table)
    public function index()
    {
        $produks = Produk::latest()->paginate(10);
        return view('produk.index', compact('produks'));
    }

    // CREATE: Menampilkan form untuk membuat produk baru
    public function create()
    {
        return view('produk.create');
    }

    // CREATE: Menyimpan produk baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'harga' => 'required|numeric|min:0',
        ]);

        $request->merge(['seller_id' => Auth::guard('seller')->id()]);

        Produk::create($request->all());

        return redirect()->route('produk.index')
                        ->with('success', 'Produk berhasil ditambahkan.');
    }

    // EDIT: Menampilkan form untuk mengedit produk tertentu
    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    // UPDATE: Memperbarui produk di database
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'harga' => 'required|numeric|min:0',
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')
                        ->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE: Menghapus produk dari database
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')
                        ->with('success', 'Produk berhasil dihapus.');
    }
}
