<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $orders = Order::with('product')
            ->where('user_id', auth()->id())
            ->when($search, function($query) use ($search) {
                $query->whereHas('product', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        // Sesuaikan path view dengan folder anda (user/orders/index atau orders/me)
        return view('user.orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'    => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'phone_number'  => 'required|string|max:20',
            'quantity'      => 'required|integer|min:1',
            'address'       => 'required|string|min:10',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        // Upload Bukti Pembayaran
        $path = null;
        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        Order::create([
            'user_id'       => Auth::id(),
            'product_id'    => $request->product_id,
            'customer_name' => $request->customer_name,
            'phone_number'  => $request->phone_number,
            'quantity'      => $request->quantity,
            'total_price'   => $product->price * $request->quantity,
            'address'       => $request->address,
            'payment_proof' => $path,
            'status'        => 'Diproses',
        ]);

        $product->decrement('stock', $request->quantity);

        return redirect()->route('orders.me')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($order->status !== 'Diproses') {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        // Kembalikan stok
        $order->product->increment('stock', $order->quantity);

        // Hapus foto bukti bayar
        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->delete();

        return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }
}