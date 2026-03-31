<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Buku;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $totalOrders = Pesanan::where('user_id', $user->id)->count();
        $pendingOrders = Pesanan::where('user_id', $user->id)->where('status', 'pending')->count();
        $completedOrders = Pesanan::where('user_id', $user->id)->where('status', 'completed')->count();
        
        // Get latest books
        $newBooks = Buku::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('user.dashboard', compact('totalOrders', 'pendingOrders', 'completedOrders', 'newBooks'));
    }
}
