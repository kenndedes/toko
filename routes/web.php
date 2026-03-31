<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Buku;

Route::get('/', function () {
    $newBooks = Buku::orderBy('created_at', 'desc')->take(10)->get();
    return view('welcome', compact('newBooks'));
})->name('welcome');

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
Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\User\UserDashboardController::class, 'index'])->name('user.dashboard');
    
    // Catalog
    Route::get('/catalog', [App\Http\Controllers\User\CatalogController::class, 'index'])->name('user.catalog');
    Route::get('/catalog/{book}', [App\Http\Controllers\User\CatalogController::class, 'show'])->name('user.catalog.show');
    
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
