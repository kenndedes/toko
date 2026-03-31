<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with(['user', 'pembayaran', 'detailPesanan.buku'])
            ->latest()
            ->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function confirm(Pesanan $order)
    {
        if ($order->pembayaran && $order->pembayaran->status === 'pending') {
            $order->pembayaran->update(['status' => 'confirmed']);
            $order->update(['status' => 'confirmed']);
            
            return back()->with('success', 'Pembayaran berhasil disetujui! Pesanan telah dikonfirmasi.');
        }

        return back()->with('error', 'Pembayaran sudah diproses atau belum ada!');
    }

    public function reject(Pesanan $order)
    {
        if ($order->pembayaran && $order->pembayaran->status === 'pending') {
            $order->pembayaran->update(['status' => 'failed']);
            $order->update(['status' => 'cancelled']);
            
            return back()->with('success', 'Pembayaran ditolak. Pesanan dibatalkan.');
        }

        return back()->with('error', 'Pembayaran sudah diproses atau belum ada!');
    }

    public function accept(Pesanan $order)
    {
        if ($order->status === 'pending') {
            $order->update(['status' => 'confirmed']);
            
            return back()->with('success', 'Pesanan berhasil diterima dan dikonfirmasi!');
        }

        return back()->with('error', 'Pesanan sudah diproses!');
    }

    public function rejectOrder(Pesanan $order)
    {
        if ($order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
            
            // Also reject payment if exists
            if ($order->pembayaran && $order->pembayaran->status === 'pending') {
                $order->pembayaran->update(['status' => 'failed']);
            }
            
            return back()->with('success', 'Pesanan berhasil ditolak dan dibatalkan.');
        }

        return back()->with('error', 'Pesanan sudah diproses!');
    }

    public function updateStatus(Pesanan $order, Request $request)
    {
        $validStatuses = ['processing', 'packed', 'shipping', 'completed'];
        
        if (!in_array($request->status, $validStatuses)) {
            return back()->with('error', 'Status tidak valid!');
        }

        // Validate status progression
        $allowedTransitions = [
            'confirmed' => ['processing', 'packed', 'shipping', 'completed'],
            'processing' => ['packed', 'shipping', 'completed'],
            'packed' => ['shipping', 'completed'],
            'shipping' => ['completed'],
        ];

        if (!isset($allowedTransitions[$order->status]) || 
            !in_array($request->status, $allowedTransitions[$order->status])) {
            return back()->with('error', 'Transisi status tidak diizinkan!');
        }

        $order->update(['status' => $request->status]);

        $statusLabels = [
            'processing' => 'Diproses',
            'packed' => 'Dikemas',
            'shipping' => 'Dikirim',
            'completed' => 'Selesai',
        ];

        return back()->with('success', 'Status pesanan berhasil diubah menjadi "' . $statusLabels[$request->status] . '"');
    }
}
