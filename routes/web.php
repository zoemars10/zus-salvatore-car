<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// === GRUP ADMIN ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [LaporanController::class, 'dashboardAdmin'])->name('admin.dashboard');

    Route::resource('kendaraan', KendaraanController::class)->except(['show']);

    Route::get('/transaksi', [TransaksiController::class, 'indexAdmin'])->name('admin.transaksi.index');
    Route::put('/transaksi/{transaksi}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('admin.transaksi.kembalikan');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('admin.laporan.pdf');
});

// === GRUP PELANGGAN ===
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->group(function () {
    Route::get('/dashboard', [TransaksiController::class, 'katalog'])->name('pelanggan.dashboard');
    Route::post('/sewa/{kendaraan}', [TransaksiController::class, 'sewa'])->name('pelanggan.sewa');
    Route::get('/riwayat', [TransaksiController::class, 'riwayatPelanggan'])->name('pelanggan.riwayat');
});