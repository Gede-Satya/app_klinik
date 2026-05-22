<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ScanController;    

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    // Rute yang bisa diakses user & admin (atau buat middleware admin khusus)
    Route::resource('pasien', App\Http\Controllers\PasienController::class);
    Route::resource('poli', App\Http\Controllers\PoliController::class);
    Route::resource('daftar', App\Http\Controllers\DaftarController::class);

    // Contoh rute khusus admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard'); // Pastikan view ini ada
    })->name('admin.dashboard');

    Route::resource('obat', ObatController::class);

    Route::get('/scan-stock', [App\Http\Controllers\ScanController::class, 'index']);

    Route::post('/scan-stock', [App\Http\Controllers\ScanController::class, 'scan']);
});
