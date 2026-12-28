<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrasiController;
use Illuminate\Support\Facades\Route;

// Endpoint ringan tanpa DB untuk pembanding load/stress test
Route::get('/health', function () {
    return response('OK', 200);
});

Route::get('/', function () {
    return redirect()->route('registrasi.status');
});

Route::get('/dashboard', function () {
    return redirect()->route('registrasi.status');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('registrasi')->name('registrasi.')->group(function () {
    Route::get('/status', [RegistrasiController::class, 'status'])->name('status');
    Route::get('/arsip', [RegistrasiController::class, 'arsip'])->name('arsip');
    Route::get('/log', [RegistrasiController::class, 'log'])->name('log');
    Route::get('/jadwal', [RegistrasiController::class, 'jadwal'])->name('jadwal');
    Route::get('/ambil', [RegistrasiController::class, 'ambilForm'])->name('ambil.form');
    Route::post('/ambil', [RegistrasiController::class, 'ambil'])->name('ambil');
    Route::delete('/batal/{krs}', [RegistrasiController::class, 'batal'])->name('batal');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';