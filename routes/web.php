<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman umum (bisa dilihat tanpa login)
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('produk.detail');

// Setelah login/registrasi: admin ke kelola produk, pengunjung ke katalog
Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.produk.index')
        : redirect()->route('katalog');
})->middleware('auth')->name('dashboard');

// Halaman admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('produk', ProdukController::class)->except('show')->parameters(['produk' => 'produk']);
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::delete('galeri/{galeri}', [ProdukController::class, 'hapusGaleri'])->name('galeri.hapus');
    Route::resource('kategori', KategoriController::class)->except(['show', 'create'])->parameters(['kategori' => 'kategori']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
