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
    public function index(Request $request)
    {
        $allCartItems = Keranjang::with('buku')
            ->where('user_id', auth()->id())
            ->get();

        if ($allCartItems->isEmpty()) {
            return redirect()->route('user.catalog')->with('error', 'Keranjang Anda kosong!');
        }

        $selectedCartIds = collect($request->input('selected_cart', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($request->has('selected_cart') && $selectedCartIds->isEmpty()) {
            return redirect()->route('user.cart')->with('error', 'Pilih minimal satu item untuk checkout.');
        }

        if ($selectedCartIds->isNotEmpty()) {
            $cartItems = $allCartItems->whereIn('id', $selectedCartIds->all())->values();

            if ($cartItems->isEmpty()) {
                return redirect()->route('user.cart')->with('error', 'Item yang dipilih tidak ditemukan. Silakan pilih ulang.');
            }
        } else {
            $cartItems = $allCartItems;
            $selectedCartIds = $cartItems->pluck('id')->values();
        }

        $total = $cartItems->sum(function($item) {
            return $item->buku->harga * $item->jumlah;
        });

        return view('user.checkout.index', compact('cartItems', 'total', 'selectedCartIds'));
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
            'metode_pembayaran' => 'required|in:cod',
            'selected_cart' => 'nullable|array',
            'selected_cart.*' => 'integer',
        ]);

        $allCartItems = Keranjang::with('buku')
            ->where('user_id', auth()->id())
            ->get();

        if ($allCartItems->isEmpty()) {
            return redirect()->route('user.catalog')->with('error', 'Keranjang Anda kosong!');
        }

        $selectedCartIds = collect($validated['selected_cart'] ?? [])
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($selectedCartIds->isNotEmpty()) {
            $cartItems = $allCartItems->whereIn('id', $selectedCartIds->all())->values();
        } else {
            $cartItems = $allCartItems;
        }

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart')->with('error', 'Pilih minimal satu item untuk checkout.');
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
            $buktiPath = 'COD';
            $paymentStatus = 'pending';

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'bukti_transfer' => $buktiPath,
                'status' => $paymentStatus,
                'metode_pembayaran' => $validated['metode_pembayaran'],
            ]);

            // Clear selected cart items only
            Keranjang::whereIn('id', $cartItems->pluck('id')->all())->delete();
        });

        return redirect()->route('user.orders')->with('success', 'Pesanan berhasil dibuat! Menunggu konfirmasi admin.');
    }
}
