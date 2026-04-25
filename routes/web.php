<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

// halaman awal → login dulu
Route::get('/', function () {
    return redirect('/login');
});

// setelah login → ke products
Route::get('/dashboard', function () {
    return redirect('/products');
})->middleware(['auth'])->name('dashboard');

// CRUD PRODUK (INI YANG TADI KURANG ❗)
Route::resource('products', ProductController::class)->middleware('auth');

// profile (opsional, boleh ada)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/products/export/pdf', [ProductController::class, 'exportPdf']);
Route::get('/products/export/excel', [ProductController::class, 'exportExcel']);

// auth (login/logout)
require __DIR__.'/auth.php';