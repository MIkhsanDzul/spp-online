<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ParentController;

// 1. IMPORT CLASS MIDDLEWARE-NYA DI SINI
use App\Http\Middleware\JwtFromCookie; 

// Route Login (Public)
Route::get('/', function () { return view('auth.login-parent'); })->name('login-parent');
Route::post('/orang-tua/login', [AuthController::class, 'loginParent']);
Route::post('/orang-tua/logout', [AuthController::class, 'logoutParent']);

Route::get('/admin-login', function () { return view('auth.login'); })->name('login.admin');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// 2. GUNAKAN CLASS-NYA LANGSUNG DI SINI (Bukan pakai 'jwt.cookie')
Route::middleware([JwtFromCookie::class])->group(function () {
    
    // Rute Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('siswa', SiswaController::class);

    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
    Route::put('/pembayaran/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::post('/pembayaran/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');

    Route::resource('metode-pembayaran', MetodePembayaranController::class);
    // Route::get('/metode-pembayaran', [MetodePembayaranController::class, 'index'])->name('metode.index');
    // Route::post('/metode-pembayaran', [MetodePembayaranController::class, 'store'])->name('metode.store');
    // Route::put('/metode-pembayaran/{id}', [MetodePembayaranController::class, 'update'])->name('metode.update');
    // Route::delete('/metode-pembayaran/{id}', [MetodePembayaranController::class, 'destroy'])->name('metode.destroy');

    // RUTE ORANG TUA (WAJIB ADA AGAR TIDAK ERROR 500)
    Route::get('/orang-tua/dashboard', [ParentController::class, 'dashboard'])->name('parent.dashboard');
    Route::get('/orang-tua/riwayat', [ParentController::class, 'history'])->name('parent.history');
    Route::get('/orang-tua/pembayaran/{monthId}', [ParentController::class, 'detail'])->name('payment.detail');
    Route::post('/orang-tua/pembayaran/bayar', [ParentController::class, 'process'])->name('payment.process');
});