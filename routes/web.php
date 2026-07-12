<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TentangContoller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', [TentangContoller::class, 'index']);

// Rute publik (bisa diakses siapa saja tanpa login)
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

// Rute khusus admin
// Kita tempelkan 2 gembok: 'auth' (harus login) dan 'role:admin' (role harus admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');

    // Rute untuk menampilkan form edit produk spesifik berdasarkan {id}
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit']);

    // Rute untuk memproses perubahan data (menggunakan PUT)
    Route::put('/produk/{id}', [ProdukController::class, 'update']);

    Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);

    Route::get('/produk/cetak-pdf', [ProdukController::class, 'cetakPdf']);

    Route::get('/admin/pesanan', [PesananController::class, 'adminIndex']);
    Route::put('/admin/pesanan/{id}', [PesananController::class, 'updateStatus']);
});

// Rute untuk tamu (Guest)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

// Rute logout harus menggunakan POST demi keamanan (mencegah CSRF logout)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute untuk pelanggan (customer)
Route::get('/pesanan', [PesananController::class, 'index']);
Route::get('/pesanan/create', [PesananController::class, 'create']);
Route::post('/pesanan', [PesananController::class, 'store']);