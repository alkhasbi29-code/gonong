<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/papan-informasi', [DashboardController::class, 'publik'])->name('publik');
Route::get('/warga', [DashboardController::class, 'tampilanWarga'])->name('warga.index');
Route::get('/api/latest-data', [DashboardController::class, 'getLatestData'])->name('api.latest');
// Halaman depan
Route::get('/', function () {
    return view('welcome');
});

// Halaman Dashboard Admin
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

// Halaman Dashboard Admin Baru
Route::get('/admin', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

// Rute untuk menyimpan data warga dari form web
Route::post('/warga', [DashboardController::class, 'storeWarga'])
    ->middleware(['auth', 'admin'])
    ->name('warga.store');

// Rute untuk menghapus data warga
Route::delete('/warga/{id}', [DashboardController::class, 'destroyWarga'])
    ->middleware(['auth', 'admin'])
    ->name('warga.destroy');

// Rute bawaan Laravel Breeze untuk Profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
