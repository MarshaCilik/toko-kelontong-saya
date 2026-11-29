<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PengelolaanController;
use App\Http\Controllers\LoginController;


Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login.index');
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.proses');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
});


Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/pengelolaan', [PengelolaanController::class, 'index'])->name('pengelolaan.index');
    Route::post('/pengelolaan', [PengelolaanController::class, 'store'])->name('pengelolaan.store');
    Route::delete('/pengelolaan/{product}', [PengelolaanController::class, 'destroy'])->name('pengelolaan.destroy');

    Route::get('/{product}/edit', [PengelolaanController::class, 'edit'])->name('products.edit');
    Route::put('/{product}/edit', [PengelolaanController::class, 'update'])->name('pengelolaan.update');
});


Route::middleware('auth')->group(function () {
    Route::get('/{product}', [ProductController::class, 'detailproduct'])->name('products.detail');
});