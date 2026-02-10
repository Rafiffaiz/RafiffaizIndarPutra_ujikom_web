<?php

 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\PelangganController; 
use App\Http\Controllers\BarangController; 
use App\Http\Controllers\PenjualanController; 

    Route::get('/dashboard', function () { 
        return view('dashboard'); 
    })->name('dashboard'); 

    Route::get('/', [PelangganController::class, 'index']);
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index'); 
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store'); 
    Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit'); 
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update'); 
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy'); 
    
    Route::get('/', [PelangganController::class, 'index']);
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index'); 
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create'); 
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store'); 
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit'); 
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update'); 
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

    Route::get('/', [PenjualanController::class, 'index']);
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

Route::get('/penjualan/{id}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit');
Route::put('/penjualan/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
