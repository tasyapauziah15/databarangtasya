<?php

use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
Route::get('/barang/{id}/edit', [barangcontroller::class, 'edit'])->name('barang.edit');
Route::put('/barang/{id}', [barangcontroller::class, 'update'])->name('barang.update');
Route::delete('/barang/{id}', [barangcontroller::class, 'destroy'])->name('barang.destroy');