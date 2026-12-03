<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Security\ItemController;
use App\Http\Controllers\Security\PickupController;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/barang/{item}', [CatalogController::class, 'show'])->name('catalog.show');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grup Security
Route::middleware(['auth', 'role:security'])->prefix('security')->name('security.')->group(function () {
    Route::resource('items', ItemController::class);

    // Pengambilan barang dan riwayat
    Route::get('items/{item}/pengambilan', [PickupController::class, 'create'])->name('pickups.create');
    Route::post('items/{item}/pengambilan', [PickupController::class, 'store'])->name('pickups.store');
    Route::get('riwayat', [PickupController::class, 'index'])->name('pickups.index');
});

// Grup Pelapor OB (role di database: pelapor)
Route::middleware(['auth', 'role:pelapor'])->prefix('ob')->name('ob.')->group(function () {
    // Sementara, diganti saat fitur Laporan OB dikerjakan
    Route::get('laporan/buat', function () {
        return view('placeholder', ['judul' => 'Dashboard Pelapor OB']);
    })->name('reports.create');
});