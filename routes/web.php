<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\KamarController;

// Halaman utama diarahkan ke dashboard
Route::get('/', [DashboardController::class, 'index'])->name('Dashboard');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('Dashboard');
// Data Customer
Route::resource('customer', CustomerController::class);
// Data Kamar
Route::resource('kamar', KamarController::class);
// Data Reservasi
Route::resource('reservasi', ReservasiController::class);