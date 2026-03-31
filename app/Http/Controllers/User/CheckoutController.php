<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Keranjang::with('buku')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.catalog')->with('error', 'Keranjang Anda kosong!');
        }

        $total = $cartItems->sum(function($item) {
            return $item->buku->harga * $item->jumlah;
        });

        return view('user.checkout.index', compact('cartItems', 'total'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:15',
            'alamat_pengiriman' => 'required|string',
            'provinsi' => 'required|string',
            'kota' => 'required|string',
            'kecamatan' => 'required|string',
            'kodepos' => 'required|string|max:5',
            'catatan' => 'nullable|string',
            'shipping' => 'required|in:regular,express',
            'metode_pembayaran' => 'required|in:transfer,gopay',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        $cartItems = Keranjang::with('buku')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.catalog')->with('error', 'Keranjang Anda kosong!');
        }

        // Check stock
        foreach ($cartItems as $item) {
            if ($item->buku->stok < $item->jumlah) {
                return back()->with('error', "Stok buku '{$item->buku->judul}' tidak mencukupi!");
            }
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->buku->harga * $item->jumlah;
        });

        // Calculate shipping cost
        $shippingCost = $validated['shipping'] === 'express' ? 35000 : 15000;
        $total = $subtotal + $shippingCost;

        // Format complete address
        $fullAddress = $validated['alamat_pengiriman'] . ', ' . 
                       $validated['kecamatan'] . ', ' . 
                       $validated['kota'] . ', ' . 
                       $validated['provinsi'] . ' ' . 
                       $validated['kodepos'];
        
        if (!empty($validated['catatan'])) {
            $fullAddress .= ' (Catatan: ' . $validated['catatan'] . ')';
        }

        DB::transaction(function() use ($validated, $cartItems, $total, $fullAddress, $request) {
            // Create order
            $pesanan = Pesanan::create([
                'user_id' => auth()->id(),
                'total_harga' => $total,
                'status' => 'pending',
                'alamat_pengiriman' => $fullAddress,
            ]);

            // Create order details and update stock
            foreach ($cartItems as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'buku_id' => $item->buku_id,
                    'jumlah' => $item->jumlah,
                    'harga' => $item->buku->harga,
                ]);

                // Update stock
                $item->buku->decrement('stok', $item->jumlah);
            }

            // Create payment
            $buktiPath = null;
            if ($request->hasFile('bukti_transfer')) {
                $buktiPath = $request->file('bukti_transfer')->store('payments', 'public');
            }

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'bukti_transfer' => $buktiPath,
                'status' => 'pending',
                'metode_pembayaran' => $validated['metode_pembayaran'],
            ]);

            // Clear cart
            Keranjang::where('user_id', auth()->id())->delete();
        });

        return redirect()->route('user.orders')->with('success', 'Pesanan berhasil dibuat! Menunggu konfirmasi admin.');
    }
}
