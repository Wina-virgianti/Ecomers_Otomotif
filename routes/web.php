<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DokumentasiController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Katalog (public)
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{barang}', [KatalogController::class, 'show'])->name('katalog.show');

// Cart (customer)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
});
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

// Checkout (customer)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/confirm/{pembayaran}', [CheckoutController::class, 'confirm'])->name('checkout.confirm');
    Route::post('/checkout/upload/{pembayaran}', [CheckoutController::class, 'uploadBukti'])->name('checkout.uploadBukti');
});

// Pesanan (customer)
Route::middleware('auth')->group(function () {
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pembayaran}/konfirmasi-diterima', [PembayaranController::class, 'konfirmasiDiterima'])->name('pesanan.konfirmasiDiterima');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('user', UserController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('lokasi', LokasiController::class);
    Route::get('/barang/laporan', [BarangController::class, 'cetakLaporan'])->name('barang.laporan');
    Route::resource('barang', BarangController::class);

    // Admin Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::patch('/pembayaran/{pembayaran}/status', [PembayaranController::class, 'updateStatus'])->name('pembayaran.updateStatus');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

    // Pelacakan Pesanan (Admin)
    Route::get('/pelacakan', [PembayaranController::class, 'pelacakan'])->name('pelacakan.index');
    Route::patch('/pelacakan/{pembayaran}/status-pengiriman', [PembayaranController::class, 'updateStatusPengiriman'])->name('pelacakan.updateStatus');

    // Laporan
    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/penjualan/cetak', [LaporanController::class, 'cetakPenjualan'])->name('laporan.penjualan.cetak');
    Route::get('/laporan/keuangan', [LaporanController::class, 'keuangan'])->name('laporan.keuangan');
    Route::get('/laporan/keuangan/cetak', [LaporanController::class, 'cetakKeuangan'])->name('laporan.keuangan.cetak');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Dokumentasi (public)
Route::prefix('dokumentasi')->name('dokumentasi.')->group(function () {
    Route::get('/', [DokumentasiController::class, 'index'])->name('index');
    Route::get('/migrations', [DokumentasiController::class, 'migrations'])->name('migrations');
    Route::get('/models', [DokumentasiController::class, 'models'])->name('models');
    Route::get('/controllers', [DokumentasiController::class, 'controllers'])->name('controllers');
    Route::get('/views', [DokumentasiController::class, 'views'])->name('views');
    Route::get('/views-detail', [DokumentasiController::class, 'viewsDetail'])->name('views-detail');
});

require __DIR__.'/auth.php';
