<?php

use App\Http\Controllers\BiodataController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LapPembelianController;
use App\Http\Controllers\LapPenjualanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SantriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
});

Route::resource('product', ProductController::class);
Route::resource('penjualan', PenjualanController::class);
Route::resource('pembelian', PembelianController::class);
Route::resource('dosen', DosenController::class);
Route::resource('buku', BukuController::class);
Route::resource('santri', SantriController::class);
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('biodata', BiodataController::class);


//LAPORAN PENJUALAN
Route::resource('laporan/grafik_bulanan', LaporanController::class);
Route::get('laporan_penjualan', [LapPenjualanController::class, 'index'])->name('laporan_penjualan.index');
Route::get('laporan_penjualan/cetak_pdf', [LapPenjualanController::class, 'cetakPdf'])->name('laporan_penjualan.cetak_pdf');
//LAPORAN PEMBELIAN
Route::get('laporan_pembelian', [LapPembelianController::class, 'index'])->name('laporan_pembelian.index');
Route::get('laporan_pembelian/cetak_pdf', [LapPembelianController::class, 'cetakPdf'])->name('laporan_pembelian.cetak_pdf');

// UTS
Route::resource('pelanggan', PelangganController::class);
