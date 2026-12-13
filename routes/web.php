<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboard;
use Illuminate\Support\Facades\Route;

// Halaman depan (versi lengkap dibuat di Tahap 8)
Route::view('/', 'beranda')->name('beranda');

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
    });

    // Area pelanggan
    Route::middleware('role:pelanggan')->prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/dashboard', [PelangganDashboard::class, 'index'])->name('dashboard');
    });
});
