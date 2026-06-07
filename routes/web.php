<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReviewController;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Route;

// ✅ PUBLIC (USER)
Route::get('/', function () {
    try {
        $products = Product::latest()->get();
        $testimonials = Review::latest()->take(8)->get();
    } catch (\Throwable $exception) {
        $products = collect();
        $testimonials = collect();
    }

    return view('home', compact('products', 'testimonials'));
})->name('home');

Route::get('/testimonials/load', [ReviewController::class, 'load'])->name('testimonials.load');

Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::view('/about', 'about')->name('about');

// PRODUCTS PUBLIC
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// CART ROUTES
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

// ✅ ADMIN LOGIN (SEPARATE LINK - NOT IN PUBLIC NAV)
Route::get('/admin/login', function () {
    return redirect('/login?admin=true');
})->name('admin.login');

// ✅ DASHBOARD (dari Breeze → kita arahkan ke admin)
Route::get('/dashboard', function () {
    return redirect('/admin');
})->middleware(['auth', 'verified'])->name('dashboard');


// ✅ PROFILE (biarin, ini dari Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 🔐 ADMIN PANEL (INI YANG KITA TAMBAH)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', function () {
        return redirect('/admin/dashboard');
    });

    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'testimonialCount' => Review::count(),
            'recentProducts' => Product::latest()->take(4)->get(),
            'recentTestimonials' => Review::latest()->take(4)->get(),
        ]);
    })->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show', 'index']);
    Route::get('products', [ProductController::class, 'adminIndex'])->name('products.index');
    Route::resource('testimonials', App\Http\Controllers\AdminTestimonialController::class)->except(['show']);
});


// AUTH (WAJIB)
require __DIR__.'/auth.php';
require __DIR__.'/settings.php';