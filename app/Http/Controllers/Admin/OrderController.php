<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $orders = Order::with(['user', 'product.category'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('product', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.order.index', compact('orders', 'status', 'search'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'product.category'])->findOrFail($id);
        return view('admin.order.show', compact('order'));
    }

    // FUNGSI UPDATE YANG SUDAH DISATUKAN
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            // Izinkan status Dibatalkan di sini
            'status' => 'required|in:Diproses,Dikirim,Selesai,Dibatalkan',
        ]);

        // LOGIKA STOK: Jika status berubah JADI Dibatalkan
        if ($request->status == 'Dibatalkan' && $order->status != 'Dibatalkan') {
            if ($order->product) {
                $order->product->increment('stock', $order->quantity);
            }
        } 
        // LOGIKA STOK: Jika status berubah DARI Dibatalkan ke status lain (Re-order)
        elseif ($request->status != 'Dibatalkan' && $order->status == 'Dibatalkan') {
            if ($order->product) {
                $order->product->decrement('stock', $order->quantity);
            }
        }

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // FUNGSI CANCEL (Untuk tombol khusus batal)
    public function cancel($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        if ($order->product) {
            $order->product->increment('stock', $order->quantity);
        }

        $order->update(['status' => 'Dibatalkan']);

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
    }
}