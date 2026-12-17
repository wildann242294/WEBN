<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Katalog & Detail Produk
Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/produk/{slug}', [StoreController::class, 'show'])->name('store.show');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Keranjang Belanja
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/promo', [CartController::class, 'applyPromo'])->name('cart.promo');

// Checkout & Pembayaran
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Lacak Pesanan & Riwayat Akun
Route::get('/lacak-pesanan', [OrderController::class, 'track'])->name('orders.track');
Route::get('/akun/pesanan', [OrderController::class, 'history'])->middleware('auth')->name('orders.history');
