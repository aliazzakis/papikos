<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kamar - accessible by all authenticated users for viewing
    Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        // Kamar CRUD (except index)
        Route::get('/kamar/create', [KamarController::class, 'create'])->name('kamar.create');
        Route::post('/kamar', [KamarController::class, 'store'])->name('kamar.store');
        Route::get('/kamar/{no_kamar}/edit', [KamarController::class, 'edit'])->name('kamar.edit');
        Route::put('/kamar/{no_kamar}', [KamarController::class, 'update'])->name('kamar.update');
        Route::delete('/kamar/{no_kamar}', [KamarController::class, 'destroy'])->name('kamar.destroy');

        // Penghuni CRUD
        Route::resource('penghuni', PenghuniController::class);

        // Sewa CRUD
        Route::get('/sewa', [SewaController::class, 'index'])->name('sewa.index');
        Route::get('/sewa/create', [SewaController::class, 'create'])->name('sewa.create');
        Route::post('/sewa', [SewaController::class, 'store'])->name('sewa.store');
        Route::get('/sewa/{id}/detail', [SewaController::class, 'detail'])->name('sewa.detail');
        Route::get('/sewa/{id}/perpanjang', [SewaController::class, 'perpanjang'])->name('sewa.perpanjang');
        Route::post('/sewa/{id}/perpanjang', [SewaController::class, 'storePerpanjang'])->name('sewa.storePerpanjang');
        Route::post('/sewa/{id}/selesai', [SewaController::class, 'selesai'])->name('sewa.selesai');

        // Pembayaran Admin
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran/{id}/konfirmasi', [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
        Route::post('/pembayaran/{id}/tolak', [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');

        // Pengaduan Admin
        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{id}/tanggapi', [PengaduanController::class, 'tanggapi'])->name('pengaduan.tanggapi');
        Route::post('/pengaduan/{id}/tanggapi', [PengaduanController::class, 'storeTanggapan'])->name('pengaduan.storeTanggapan');
    });

    // Penghuni only routes
    Route::middleware('role:penghuni')->group(function () {
        // Pembayaran Penghuni
        Route::get('/pembayaran/histori', [PembayaranController::class, 'histori'])->name('pembayaran.histori');
        Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
        Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

        // Pengaduan Penghuni
        Route::get('/pengaduan/saya', [PengaduanController::class, 'saya'])->name('pengaduan.saya');
        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    });
});
