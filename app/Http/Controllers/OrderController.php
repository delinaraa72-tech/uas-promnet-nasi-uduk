<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Menampilkan riwayat pesanan milik pelanggan yang sedang login
    public function index()
    {
        if ($redirect = $this->tolakAdmin()) return $redirect;

        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Menampilkan halaman konfirmasi checkout
    public function checkout()
    {
        if ($redirect = $this->tolakAdmin()) return $redirect;

        $cart = session()->get('cart', []);

        if (count($cart) === 0) {
            return redirect()->route('home')->with('error', 'Keranjang belanjamu masih kosong!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    // Memproses penyimpanan transaksi & pengurangan stok otomatis
    public function processCheckout(Request $request)
    {
        if ($redirect = $this->tolakAdmin()) return $redirect;

        $cart = session()->get('cart', []);

        if (count($cart) === 0) {
            return redirect()->route('home')->with('error', 'Keranjang belanjamu masih kosong!');
        }

        $request->validate([
            'alamat_pengiriman' => 'required|string|max:500',
            'catatan'           => 'nullable|string|max:255',
        ], [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        try {
            DB::beginTransaction();

            $totalHarga = 0;
            foreach ($cart as $id => $item) {
                $product = Product::lockForUpdate()->findOrFail($id);

                if ($product->stok < $item['qty']) {
                    DB::rollBack();
                    return redirect()->route('cart.index')
                        ->with('error', 'Stok untuk ' . $product->nama_produk . ' tidak mencukupi (tersisa ' . $product->stok . ' porsi).');
                }

                $totalHarga += $product->harga * $item['qty'];
            }

            // 1. Simpan Header Transaksi ke tabel orders
            $infoPengiriman = 'Alamat: ' . $request->alamat_pengiriman;
            if ($request->filled('catatan')) {
                $infoPengiriman .= ' | Catatan: ' . $request->catatan;
            }

            $order = Order::create([
                'user_id'        => Auth::id(),
                'kode_transaksi' => 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'total_harga'    => $totalHarga,
                'status'         => 'pending',
                'catatan'        => $infoPengiriman,
            ]);

            // 2. Simpan Rincian Item ke order_items & Kurangi Stok Produk
            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'jumlah'       => $item['qty'],
                    'harga_satuan' => $product->harga,
                    'subtotal'     => $product->harga * $item['qty'],
                ]);

                // Kurangi stok otomatis
                $product->decrement('stok', $item['qty']);
            }

            DB::commit();

            // 3. Kosongkan keranjang di session
            session()->forget('cart');

            return redirect()->route('orders.index')
                ->with('success', 'Pesanan berhasil dibuat! Kode Transaksi: ' . $order->kode_transaksi);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }
    }

    public function cancel(Order $order)
    {
        // Validasi sebelum membatalkan pesanan
        // 1. Pastikan pesanan milik pelanggan yang sedang login
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // 2. Hanya pesanan berstatus 'pending' yang bisa dibatalkan
        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan yang sudah diproses atau selesai tidak dapat dibatalkan.');
        }

        // 3. Ubah status & kembalikan stok menu secara atomik
        DB::transaction(function () use ($order) {
            $order->update(['status' => 'dibatalkan']);

            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stok', $item->jumlah);
                }
            }
        });

        return back()->with('success', 'Pesanan ' . $order->kode_transaksi . ' berhasil dibatalkan dan stok telah dikembalikan.');
    }

    // Menampilkan struk pesanan untuk pelanggan atau admin
    public function receipt(Order $order)
    {
        // 1. Keamanan: Hanya pemilik pesanan atau Admin yang boleh melihat struk ini
        if ($order->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke struk pesanan ini.');
        }

        // 2. Validasi Status: Struk hanya bisa dicetak jika pesanan sudah selesai
        if ($order->status !== 'selesai') {
            return back()->with('error', 'Struk hanya dapat dicetak untuk pesanan yang sudah selesai.');
        }

        $order->load(['user', 'items.product']);

        return view('orders.receipt', compact('order'));
    }

    // Mencegah akun Admin mengakses fitur pemesanan pelanggan
    private function tolakAdmin()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun Admin tidak dapat melakukan transaksi pembelian.');
        }

        return null;
    }
}