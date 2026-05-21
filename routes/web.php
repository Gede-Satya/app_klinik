<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function() {
    // Rute yang bisa diakses user & admin (atau buat middleware admin khusus)
    Route::resource('pasien', App\Http\Controllers\PasienController::class);
    Route::resource('poli', App\Http\Controllers\PoliController::class);
    Route::resource('daftar', App\Http\Controllers\DaftarController::class);

    // Contoh rute khusus admin
    Route::get('/admin/dashboard', function() {
        return view('admin.dashboard'); // Pastikan view ini ada
    })->name('admin.dashboard');
});