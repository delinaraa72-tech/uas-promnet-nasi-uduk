<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan halaman keranjang belanja
    public function index()
    {
        if ($redirect = $this->tolakAdmin()) return $redirect;

        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    // Menambahkan menu ke keranjang (Session)
    public function add(Request $request, $id)
    {
        if ($redirect = $this->tolakAdmin()) return $redirect;

        $product = Product::findOrFail($id);

        if ($product->stok < 1) {
            return back()->with('error', 'Maaf, stok menu ini sedang habis.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            // Cek agar jumlah di keranjang tidak melebihi stok database
            if ($cart[$id]['qty'] + 1 > $product->stok) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia (' . $product->stok . ' porsi).');
            }
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'nama_produk' => $product->nama_produk,
                'harga'       => $product->harga,
                'gambar'      => $product->gambar,
                'qty'         => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', $product->nama_produk . ' berhasil ditambahkan ke keranjang!');
    }

    // Mengubah jumlah porsi item di keranjang
    public function update(Request $request, $id)
    {
        if ($redirect = $this->tolakAdmin()) return $redirect;

        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($request->qty > $product->stok) {
                return back()->with('error', 'Stok maksimal hanya ' . $product->stok . ' porsi.');
            }
            $cart[$id]['qty'] = (int) $request->qty;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Jumlah pesanan diperbarui.');
    }

    // Menghapus item dari keranjang
    public function remove($id)
    {
        if ($redirect = $this->tolakAdmin()) return $redirect;

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Menu dihapus dari keranjang.');
    }

    // Mencegah akun Admin mengakses fitur keranjang belanja
    private function tolakAdmin()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun Admin tidak dapat melakukan transaksi pembelian.');
        }

        return null;
    }
}