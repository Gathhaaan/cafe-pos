<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KategoriController;

// Otomatis arahkan halaman depan ke halaman Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rute Kasir Cafe (Hanya bisa diakses kalau sudah login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Arahkan dashboard ke DashboardController kita
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route untuk CRUD Kategori & Menu
    Route::resource('kategori', KategoriController::class);
    Route::resource('menu', MenuController::class);

    // Route untuk fitur Transaksi / Kasir
    Route::get('/transaksi', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi/checkout', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.detail');
});

// Rute Profile bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';