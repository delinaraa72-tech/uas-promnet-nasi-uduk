<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan seluruh data penjualan masuk + Search & Filter Status
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product'])->latest();

        if ($request->filled('search')) {
            $query->where('kode_transaksi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function ($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        return view('admin.orders.index', compact('orders'));
    }

    // Mengubah status pesanan (pending, diproses, selesai, dibatalkan)
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        // Jika dibatalkan dan sebelumnya belum dibatalkan, kembalikan stok produk
        if ($request->status === 'dibatalkan' && $order->status !== 'dibatalkan') {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stok', $item->jumlah);
                }
            }
        }

        $order->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status pesanan ' . $order->kode_transaksi . ' berhasil diperbarui menjadi ' . strtoupper($request->status) . '!');
    }
}