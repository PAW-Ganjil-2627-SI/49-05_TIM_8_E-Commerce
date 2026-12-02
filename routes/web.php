<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\WilayahController;



Route::get('/tes-koneksi', function () {
 try {
    DB::connection()->getPdo();
    return "DB berhasil connect!";
 } catch (\Exception $e){
    return "DB gagal connect " . $e->getMessage();
 }
})->withoutMiddleware('web');

Route::get('/daftar-pelanggan', [PelangganController::class, 'daftar'])->name('pelanggan.daftar');

Route::get('/pelanggan/wilayah', [WilayahController::class, 'index']);

Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');

Route::get('/', [PelangganController::class, 'index'])->name('home');
Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');

Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');

Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])
    ->name('pelanggan.edit');

Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])
    ->name('pelanggan.update');

Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
    ->name('pelanggan.destroy');

    



   



