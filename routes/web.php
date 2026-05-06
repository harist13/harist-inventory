<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\LaporanController;



// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::resource('produk', ProdukController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::post('/produk/{produk}/stok', [ProdukController::class, 'sesuaikanStok'])->name('produk.stok');
    Route::resource('pesanan', PesananController::class)->only(['index', 'create', 'store', 'update', 'destroy']);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    
});


