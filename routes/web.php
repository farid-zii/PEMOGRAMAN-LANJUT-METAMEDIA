<?php

use App\Http\Controllers\BiodataController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SantriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
});

Route::resource('dosen', DosenController::class);
Route::resource('buku', BukuController::class);
Route::resource('santri', SantriController::class);
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('biodata', BiodataController::class);


// UTS
Route::resource('pelanggan', PelangganController::class);
