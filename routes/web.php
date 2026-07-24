<?php

use App\Http\Controllers\MobilController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// CRUD Mobil (armada)
Route::resource('mobils', MobilController::class);

// CRUD Transaksi (transaksi/pelanggan)
Route::resource('transaksis', TransaksiController::class);
