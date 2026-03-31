<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['pembayaran', 'detailPesanan.buku'])
            ->where('user_id', auth()->id());

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    public function cancel($id)
    {
        $order = Pesanan::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Check if order can be cancelled (not yet shipped or completed)
        if (in_array($order->status, ['shipping', 'completed', 'cancelled'])) {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dalam proses pengiriman atau selesai.');
        }

        // Update order status to cancelled
        $order->update(['status' => 'cancelled']);

        // Update payment status if exists
        if ($order->pembayaran) {
            $order->pembayaran->update(['status' => 'failed']);
        }

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
