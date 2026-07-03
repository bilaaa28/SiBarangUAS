<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\AdminController;

Route::redirect('/', '/admin/login');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Barang CRUD
        Route::get('/barang', [AdminController::class, 'barangIndex'])->name('admin.barang.index');
        Route::get('/barang/create', [AdminController::class, 'barangCreate'])->name('admin.barang.create');
        Route::post('/barang/store', [AdminController::class, 'barangStore'])->name('admin.barang.store');
        Route::get('/barang/{id}/edit', [AdminController::class, 'barangEdit'])->name('admin.barang.edit');
        Route::put('/barang/{id}', [AdminController::class, 'barangUpdate'])->name('admin.barang.update');
        Route::delete('/barang/{id}', [AdminController::class, 'barangDestroy'])->name('admin.barang.destroy');

        // Kategori CRUD
        Route::get('/kategori', [AdminController::class, 'kategoriIndex'])->name('admin.kategori.index');
        Route::post('/kategori', [AdminController::class, 'kategoriStore'])->name('admin.kategori.store');
        Route::put('/kategori/{id}', [AdminController::class, 'kategoriUpdate'])->name('admin.kategori.update');
        Route::delete('/kategori/{id}', [AdminController::class, 'kategoriDestroy'])->name('admin.kategori.destroy');
    });
});
