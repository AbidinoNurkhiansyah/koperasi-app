<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth + Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Barang CRUD
    Route::resource('barang', BarangController::class);

    // Transaksi Barang Keluar
    Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store']);

    // Laporan & Chart API
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/api/laporan/monthly', [LaporanController::class, 'getMonthlyData'])->name('api.laporan.monthly');
    Route::get('/api/laporan/daily/{month}', [LaporanController::class, 'getDailyData'])->name('api.laporan.daily');
    Route::get('/api/laporan/sales', [LaporanController::class, 'getSalesData'])->name('api.laporan.sales');

    // User Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{username}', [UserController::class, 'destroy'])->name('users.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
