<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Buku;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalBooks = Buku::count();
        $totalOrders = Pesanan::count();
        $pendingOrders = Pesanan::where('status', 'pending')->count();

        // Get recent activities (latest orders with user info)
        $recentActivities = Pesanan::with(['user', 'pembayaran'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalUsers', 'totalBooks', 'totalOrders', 'pendingOrders', 'recentActivities'));
    }
}
