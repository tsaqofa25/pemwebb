<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\HariLiburController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\HitungSewaController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboard;
use App\Http\Controllers\Pelanggan\SewaController;
use Illuminate\Support\Facades\Route;

// Halaman depan
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Hanya untuk pengunjung yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Hanya untuk pengguna yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Estimasi biaya sewa (dipanggil JavaScript di form transaksi)
    Route::get('/hitung-sewa', HitungSewaController::class)->name('hitung-sewa');

    // Pintu masuk dashboard: diarahkan otomatis sesuai role
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pelanggan.dashboard');
    })->name('dashboard');

    // Area admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('kendaraan', KendaraanController::class)->except('show');
        Route::resource('pelanggan', PelangganController::class)->except('show');
        Route::resource('hari-libur', HariLiburController::class)
            ->parameters(['hari-libur' => 'hariLibur'])
            ->except(['create', 'show']);

        Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store', 'show']);
        Route::patch('transaksi/{transaksi}/mulai', [TransaksiController::class, 'mulai'])->name('transaksi.mulai');
        Route::patch('transaksi/{transaksi}/batal', [TransaksiController::class, 'batal'])->name('transaksi.batal');
        Route::get('transaksi/{transaksi}/nota', [TransaksiController::class, 'nota'])->name('transaksi.nota');

        // Pengembalian kendaraan
        Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('transaksi/{transaksi}/pengembalian', [PengembalianController::class, 'create'])->name('pengembalian.create');
        Route::post('transaksi/{transaksi}/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
        Route::get('transaksi/{transaksi}/estimasi-denda', [PengembalianController::class, 'estimasi'])->name('pengembalian.estimasi');
    });

    // Area pelanggan
    Route::middleware('role:pelanggan')->prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/dashboard', [PelangganDashboard::class, 'index'])->name('dashboard');

        Route::resource('sewa', SewaController::class)
            ->parameters(['sewa' => 'transaksi'])
            ->only(['index', 'create', 'store', 'show']);
        Route::patch('sewa/{transaksi}/batal', [SewaController::class, 'batal'])->name('sewa.batal');
        Route::get('sewa/{transaksi}/nota', [SewaController::class, 'nota'])->name('sewa.nota');
    });
});
