<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kasir;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;


// ---------- Publik: katalog ----------
Route::get('/', [Buyer\CatalogController::class, 'index'])->name('catalog.index');
Route::get('/buku/{book}', [Buyer\CatalogController::class, 'show'])->name('catalog.show');
Route::get('/sampul/{filename}', [Buyer\CatalogController::class, 'cover'])->name('book.cover')->where('filename', '[A-Za-z0-9._-]+');

// Webhook Midtrans (tanpa auth & CSRF)
Route::post('/payment/notification', [PaymentController::class, 'notification'])->name('payment.notification');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Nota & pembayaran (akses dibatasi di controller)
    Route::get('/nota/{transaction}', [TransactionController::class, 'nota'])->name('nota.show');
    Route::get('/payment/{transaction}', [PaymentController::class, 'show'])->name('payment.show');
    Route::get('/payment/{transaction}/check', [PaymentController::class, 'check'])->name('payment.check');
    Route::post('/payment/{transaction}/simulate', [PaymentController::class, 'simulate'])->name('payment.simulate');
});

// ---------- Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('users', Admin\UserController::class)->except('show');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::get('books/kode-otomatis', [Admin\BookController::class, 'nextCode'])->name('books.next-code');
    Route::resource('books', Admin\BookController::class)->except('show');

    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/excel', [Admin\ReportController::class, 'excel'])->name('reports.excel');
    Route::get('/laporan/pdf', [Admin\ReportController::class, 'pdf'])->name('reports.pdf');
});

// ---------- Kasir ----------
Route::middleware(['auth', 'role:kasir,admin'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('dashboard');
    Route::get('/transaksi', [Kasir\PosController::class, 'index'])->name('pos');
    Route::post('/transaksi/tambah', [Kasir\PosController::class, 'add'])->name('pos.add');
    Route::put('/transaksi/{book}', [Kasir\PosController::class, 'update'])->name('pos.update');
    Route::delete('/transaksi/{book}', [Kasir\PosController::class, 'remove'])->name('pos.remove');
    Route::post('/transaksi/bayar', [Kasir\PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/riwayat', [Kasir\PosController::class, 'history'])->name('history');
    Route::get('/pesanan', [Kasir\PosController::class, 'orders'])->name('orders');
    Route::patch('/pesanan/{transaction}', [Kasir\PosController::class, 'updateOrder'])->name('orders.update');
});

// ---------- Pembeli ----------
Route::middleware(['auth', 'role:pembeli'])->name('')->group(function () {
    Route::get('/pembeli/dashboard', [DashboardController::class, 'pembeli'])->name('pembeli.dashboard');
    Route::get('/keranjang', [Buyer\CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{book}', [Buyer\CartController::class, 'add'])->name('cart.add');
    Route::put('/keranjang/{book}', [Buyer\CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{book}', [Buyer\CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [Buyer\OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [Buyer\OrderController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan-saya', [Buyer\OrderController::class, 'history'])->name('orders.history');
});
