<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ShippingAdminController;
use App\Http\Controllers\Admin\UserAdminController;

// ─────────────────────────────────────────
//  PUBLIC ROUTES
// ─────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Shipment tracking (public)
Route::get('/track', [ShippingController::class, 'track'])->name('shipping.track');
Route::post('/track', [ShippingController::class, 'track'])->name('shipping.track.post');

// ─────────────────────────────────────────
//  AUTH ROUTES
// ─────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─────────────────────────────────────────
//  CUSTOMER AUTHENTICATED ROUTES
// ─────────────────────────────────────────

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::put('/dashboard/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // Orders
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Shipping Requests
    Route::get('/shipping', [ShippingController::class, 'index'])->name('shipping.index');
    Route::get('/shipping/request', [ShippingController::class, 'create'])->name('shipping.create');
    Route::post('/shipping', [ShippingController::class, 'store'])->name('shipping.store');
    Route::get('/shipping/{shipping}', [ShippingController::class, 'show'])->name('shipping.show');
});

// ─────────────────────────────────────────
//  ADMIN ROUTES
// ─────────────────────────────────────────

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Products
    Route::resource('products', ProductAdminController::class);

    // Orders
    Route::get('orders', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.updateStatus');

    // Shipping
    Route::get('shipping', [ShippingAdminController::class, 'index'])->name('shipping.index');
    Route::get('shipping/{shipping}', [ShippingAdminController::class, 'show'])->name('shipping.show');
    Route::patch('shipping/{shipping}/status', [ShippingAdminController::class, 'updateStatus'])->name('shipping.updateStatus');

    // Users
    Route::get('users', [UserAdminController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserAdminController::class, 'show'])->name('users.show');
    Route::patch('users/{user}/role', [UserAdminController::class, 'updateRole'])->name('users.updateRole');
});