<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuApiController;
use App\Http\Controllers\EkspedisiController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KursController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\VoucherDiskonController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

// Publik: boleh dibuka tanpa login
Route::get('/', [EkspedisiController::class, 'index'])->name('home');
Route::get('/daftar-ekspedisi', [EkspedisiController::class, 'daftar'])->name('ekspedisi.daftar');
Route::get('/wilayah-pengiriman', [WilayahController::class, 'index'])->name('wilayah.index');
Route::get('/voucher', [VoucherDiskonController::class, 'daftar'])->name('voucher.daftar');
Route::get('/kurs', [KursController::class, 'index'])->name('kurs.index');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/api-buku', [BukuApiController::class, 'index'])->name('katalog.api-buku');

// Hanya untuk yang BELUM login (halaman login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman khusus yang dijaga Gate
    Route::get('/rekap-ekspedisi', [EkspedisiController::class, 'rekap'])
        ->can('lihat-rekap')
        ->name('ekspedisi.rekap');

    Route::get('/voucher-rekap', [VoucherDiskonController::class, 'rekap'])
        ->can('lihat-rekap-voucher')
        ->name('voucher.rekap');

    // Katalog (khusus admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/katalog/tambah', [KatalogController::class, 'create'])->name('katalog.create');
        Route::post('/katalog', [KatalogController::class, 'store'])->name('katalog.store');
        Route::get('/katalog/{id}/edit', [KatalogController::class, 'edit'])->name('katalog.edit');
        Route::put('/katalog/{id}', [KatalogController::class, 'update'])->name('katalog.update');
        Route::delete('/katalog/{id}', [KatalogController::class, 'destroy'])->name('katalog.destroy');
    });

    // Ekspedisi (admin dan staf)
    Route::middleware('peran:admin,staf')->group(function () {
        Route::post('/ekspedisi', [EkspedisiController::class, 'store'])->name('ekspedisi.store');

        Route::get('/ekspedisi/{ekspedisi}/edit', [EkspedisiController::class, 'edit'])
            ->name('ekspedisi.edit')
            ->can('update', 'ekspedisi');

        Route::put('/ekspedisi/{ekspedisi}', [EkspedisiController::class, 'update'])
            ->name('ekspedisi.update')
            ->can('update', 'ekspedisi');
    });

    Route::delete('/ekspedisi/{ekspedisi}', [EkspedisiController::class, 'destroy'])
        ->name('ekspedisi.destroy')
        ->middleware('peran:admin')
        ->can('delete', 'ekspedisi');

    // Pelanggan dan alamat (wajib login)
    Route::get('/daftar-pelanggan', [PelangganController::class, 'daftar'])->name('pelanggan.daftar');
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');

    Route::middleware('peran:admin')->group(function () {
        Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
        Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
        Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
    });

    // Voucher diskon (admin dan kasir)
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/voucher/create', [VoucherDiskonController::class, 'create'])->name('voucher.create');
        Route::post('/voucher', [VoucherDiskonController::class, 'store'])->name('voucher.store');

        // Policy: dicek per data (kasir tidak boleh edit voucher kedaluwarsa)
        Route::get('/voucher/{voucher}/edit', [VoucherDiskonController::class, 'edit'])
            ->name('voucher.edit')
            ->can('update', 'voucher');
        Route::put('/voucher/{voucher}', [VoucherDiskonController::class, 'update'])
            ->name('voucher.update')
            ->can('update', 'voucher');
    });

    // Hapus voucher: hanya admin
    Route::delete('/voucher/{voucher}', [VoucherDiskonController::class, 'destroy'])
        ->name('voucher.destroy')
        ->middleware('role:admin');
});

// Endpoint API JSON publik (tanpa login)
Route::get('/api/katalog', function () {
    return \App\Models\KatalogProduk::all();
});