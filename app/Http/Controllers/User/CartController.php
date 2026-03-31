<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Buku;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Keranjang::with('buku')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(function($item) {
            return $item->buku->harga * $item->jumlah;
        });

        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Buku $book)
    {
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $book->stok,
        ]);

        $cartItem = Keranjang::where('user_id', auth()->id())
            ->where('buku_id', $book->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->jumlah + $validated['jumlah'];
            
            if ($newQuantity > $book->stok) {
                return back()->with('error', 'Jumlah melebihi stok tersedia!');
            }

            $cartItem->update(['jumlah' => $newQuantity]);
        } else {
            Keranjang::create([
                'user_id' => auth()->id(),
                'buku_id' => $book->id,
                'jumlah' => $validated['jumlah'],
            ]);
        }

        return back()->with('success', 'Buku berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, Keranjang $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $cart->buku->stok,
        ]);

        $cart->update(['jumlah' => $validated['jumlah']]);

        $newSubtotal = $cart->buku->harga * $validated['jumlah'];
        $newTotal = Keranjang::where('user_id', auth()->id())
            ->get()
            ->sum(function($item) {
                return $item->buku->harga * $item->jumlah;
            });

        return response()->json([
            'success' => true,
            'subtotal' => $newSubtotal,
            'total' => $newTotal,
            'subtotal_formatted' => 'Rp ' . number_format($newSubtotal, 0, ',', '.'),
            'total_formatted' => 'Rp ' . number_format($newTotal, 0, ',', '.'),
        ]);
    }

    public function remove(Keranjang $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Buku berhasil dihapus dari keranjang!');
    }
}
