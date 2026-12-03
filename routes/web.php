<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Security\ItemController;
use App\Http\Controllers\Security\PickupController;
use App\Http\Controllers\Security\MonthlyReportController;
use App\Http\Controllers\Security\ReportController as SecurityReportController;
use App\Http\Controllers\Ob\ReportController as ObReportController;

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

    // Laporan OB dan notifikasi
    Route::get('laporan-ob', [SecurityReportController::class, 'index'])->name('reports.index');
    Route::post('laporan-ob/baca-semua', [SecurityReportController::class, 'markAllRead'])->name('reports.read-all');
    Route::get('laporan-ob/{report}', [SecurityReportController::class, 'show'])->name('reports.show');
    Route::post('laporan-ob/{report}/baca', [SecurityReportController::class, 'markRead'])->name('reports.read');

    // Laporan bulanan
    Route::get('laporan-bulanan', [MonthlyReportController::class, 'index'])->name('monthly.index');
});

// Grup Pelapor OB (role di database: pelapor)
Route::middleware(['auth', 'role:pelapor'])->prefix('ob')->name('ob.')->group(function () {
    Route::get('laporan', [ObReportController::class, 'index'])->name('reports.index');
    Route::get('laporan/buat', [ObReportController::class, 'create'])->name('reports.create');
    Route::post('laporan', [ObReportController::class, 'store'])->name('reports.store');
});