<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Pastikan Anda mengimpor model Product
use App\Models\Produk;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja
     */
    public function index()
    {
        // Ambil data keranjang dari session
        $cart = session()->get('cart', []);

        // Hitung total harga
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * Tambahkan produk ke keranjang session
     */
    public function add(Produk $product)
    {
        $cart = session()->get('cart', []);

        // Cek apakah produk sudah ada di keranjang
        if (isset($cart[$product->id])) {
            // Jika ada, tambahkan kuantitasnya
            $cart[$product->id]['quantity']++;
        } else {
            // Jika belum ada, tambahkan item baru
            $cart[$product->id] = [
                "id" => $product->id,
                "nama" => $product->nama,
                "quantity" => 1,
                "harga" => $product->harga,
            ];
        }

        session()->put('cart', $cart); // Simpan kembali array cart ke session

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update kuantitas item di keranjang
     */
    public function update(Request $request)
    {
        if ($request->id && $request->quantity) {
            $cart = session()->get('cart');

            // Cari item dan update kuantitas
            $cart[$request->id]["quantity"] = $request->quantity;

            session()->put('cart', $cart);

            session()->flash('success', 'Keranjang berhasil diupdate!');
        }

        return redirect()->back();
    }

    /**
     * Hapus item dari keranjang
     */
    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');

            // Hapus item dari array cart
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            session()->flash('success', 'Produk berhasil dihapus dari keranjang!');
        }

        return redirect()->back();
    }
}
