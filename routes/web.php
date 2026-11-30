<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'storeUser'])->name('register.store');
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('kunjungans.index');
    });

    Route::resource('siswas', SiswaController::class);
    Route::resource('obats', ObatController::class);
    Route::resource('kunjungans', KunjunganController::class);

    Route::get('/export/siswas/pdf', [\App\Http\Controllers\ExportPdfController::class, 'siswas'])->name('export.siswas.pdf');
    Route::get('/export/obats/pdf', [\App\Http\Controllers\ExportPdfController::class, 'obats'])->name('export.obats.pdf');
    Route::get('/export/kunjungans/pdf', [\App\Http\Controllers\ExportPdfController::class, 'kunjungans'])->name('export.kunjungans.pdf');
});