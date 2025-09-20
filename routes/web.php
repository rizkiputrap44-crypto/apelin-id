<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RekapController;

// Login & Logout
Route::get('/', [AuthController::class,'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.post');
Route::get('/logout', [AuthController::class,'logout'])->name('logout');

// Dashboard (opsional)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Semua route di bawah ini hanya bisa diakses user login
Route::middleware('auth')->group(function () {

    // Menu absensi
    Route::get('/menu', [AbsensiController::class, 'menu'])->name('menu');

    // Form absensi berdasarkan jenis (Apel Mingguan, Apel Bulanan, Jumat Bersih)
    Route::get('/absensi/form/{jenis}', [AbsensiController::class, 'form'])->name('absensi.form');

    // Submit absensi
    Route::post('/absensi/submit', [AbsensiController::class, 'submitAbsensi'])->name('absensi.submit');

    // Rekap absensi
   Route::get('/rekap/{jenis}', [RekapController::class, 'index'])->name('rekap.index');
});
