<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use App\Http\Controllers\ContactMessageController;

Route::get('/', function (Request $request) {
    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $newBooks = Buku::where('stok', '>', 0)
            ->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();
        
        $title = 'Hasil Pencarian: ' . $search;
        $desc = 'Menampilkan hasil pencarian buku';
    } else {
        $newBooks = Buku::orderBy('created_at', 'desc')->take(10)->get();
        $title = 'Buku Terbaru';
        $desc = 'Temukan koleksi buku terbaru kami';
    }

    $stats = [
        'books' => Buku::count(),
        'customers' => User::where('role', 'user')->count(),
        'categories' => Kategori::count(),
    ];

    return view('welcome', compact('newBooks', 'stats', 'title', 'desc'));
})->name('welcome');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::post('/contact-messages', [ContactMessageController::class, 'store'])->name('contact.messages.store');

Route::get('/search-suggestions', function (Request $request) {
    $keyword = trim((string) $request->query('q', ''));

    if ($keyword === '' || strlen($keyword) < 2) {
        return response()->json([]);
    }

    $books = Buku::query()
        ->where('stok', '>', 0)
        ->where(function ($query) use ($keyword) {
            $query->where('judul', 'like', '%' . $keyword . '%')
                ->orWhere('penulis', 'like', '%' . $keyword . '%')
                ->orWhere('penerbit', 'like', '%' . $keyword . '%');
        })
        ->orderByDesc('created_at')
        ->limit(6)
        ->get(['id', 'judul', 'penulis', 'harga', 'gambar'])
        ->map(function ($book) {
            return [
                'id' => $book->id,
                'judul' => $book->judul,
                'penulis' => $book->penulis,
                'harga' => number_format((int) $book->harga, 0, ',', '.'),
                'url' => route('user.catalog.show', $book->id),
                'gambar' => $book->gambar ? asset('storage/' . $book->gambar) : null,
            ];
        })
        ->values();

    return response()->json($books);
})->name('search.suggestions');

// Redirect /dashboard based on user role
Route::get('/dashboard', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', function () {
        return view('auth.admin-login');
    })->name('admin.login');
    
    Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->name('admin.login.submit');
    
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard');
        
        // Category Management
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        
        // Book Management
        Route::resource('books', App\Http\Controllers\Admin\BookController::class);
        
        // User Management
        Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users');

        // Contact Messages
        Route::get('/messages', [App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('admin.messages.index');
        Route::post('/messages/{message}/reply', [App\Http\Controllers\Admin\ContactMessageController::class, 'reply'])->name('admin.messages.reply');
        Route::post('/messages/{message}/mark-read', [App\Http\Controllers\Admin\ContactMessageController::class, 'markRead'])->name('admin.messages.markRead');
        
        // Order Management
        Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/confirm', [App\Http\Controllers\Admin\OrderController::class, 'confirm'])->name('orders.confirm');
        Route::post('/orders/{order}/reject', [App\Http\Controllers\Admin\OrderController::class, 'reject'])->name('orders.reject');
        Route::post('/orders/{order}/accept', [App\Http\Controllers\Admin\OrderController::class, 'accept'])->name('orders.accept');
        Route::post('/orders/{order}/reject-order', [App\Http\Controllers\Admin\OrderController::class, 'rejectOrder'])->name('orders.reject.order');
        Route::post('/orders/{order}/update-status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update.status');
    });
});

// User Routes
Route::prefix('user')->group(function () {
    // Public Catalog
    Route::get('/catalog', [App\Http\Controllers\User\CatalogController::class, 'index'])->name('user.catalog');
    Route::get('/catalog/{book}', [App\Http\Controllers\User\CatalogController::class, 'show'])->name('user.catalog.show');
});

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\User\UserDashboardController::class, 'index'])->name('user.dashboard');
    
    // Cart
    Route::get('/cart', [App\Http\Controllers\User\CartController::class, 'index'])->name('user.cart');
    Route::post('/cart/add/{book}', [App\Http\Controllers\User\CartController::class, 'add'])->name('user.cart.add');
    Route::patch('/cart/update/{cart}', [App\Http\Controllers\User\CartController::class, 'update'])->name('user.cart.update');
    Route::delete('/cart/remove/{cart}', [App\Http\Controllers\User\CartController::class, 'remove'])->name('user.cart.remove');
    
    // Checkout
    Route::get('/checkout', [App\Http\Controllers\User\CheckoutController::class, 'index'])->name('user.checkout');
    Route::post('/checkout', [App\Http\Controllers\User\CheckoutController::class, 'process'])->name('user.checkout.process');
    
    // Order History
    Route::get('/orders', [App\Http\Controllers\User\OrderController::class, 'index'])->name('user.orders');
    Route::post('/orders/{id}/cancel', [App\Http\Controllers\User\OrderController::class, 'cancel'])->name('user.orders.cancel');
    
    // Address Management
    Route::get('/addresses', [App\Http\Controllers\User\AddressController::class, 'index'])->name('user.addresses.index');
    Route::get('/addresses/create', [App\Http\Controllers\User\AddressController::class, 'create'])->name('user.addresses.create');
    Route::post('/addresses', [App\Http\Controllers\User\AddressController::class, 'store'])->name('user.addresses.store');
    Route::get('/addresses/{address}/edit', [App\Http\Controllers\User\AddressController::class, 'edit'])->name('user.addresses.edit');
    Route::put('/addresses/{address}', [App\Http\Controllers\User\AddressController::class, 'update'])->name('user.addresses.update');
    Route::delete('/addresses/{address}', [App\Http\Controllers\User\AddressController::class, 'destroy'])->name('user.addresses.destroy');
    Route::post('/addresses/{address}/set-primary', [App\Http\Controllers\User\AddressController::class, 'setPrimary'])->name('user.addresses.setPrimary');
    Route::get('/addresses/{address}/get', [App\Http\Controllers\User\AddressController::class, 'getAddress'])->name('user.addresses.get');
});
