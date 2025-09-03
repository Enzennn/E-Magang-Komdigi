<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pelamar\PelamarController;
use App\Http\Controllers\Pelamar\PengajuanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



// Authentication Routes (Laravel Breeze)
require __DIR__ . '/auth.php';

// Pelamar Routes - Protected by auth and role:pelamar middleware
Route::middleware(['auth', 'role:pelamar'])->group(function () {
    Route::get('/', function () {
        return view('layouts.app');
    });
    // Dashboard Pelamar
    Route::get('/dashboard', [PelamarController::class, 'dashboard'])->name('pelamar.dashboard');

    // Pengajuan Magang Routes
    Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
        // Suggest Job - Lihat posisi magang tersedia
        Route::get('/', [PengajuanController::class, 'index'])->name('index');

        // Form pengajuan magang
        Route::get('/create', [PengajuanController::class, 'create'])->name('create');
        Route::post('/', [PengajuanController::class, 'store'])->name('store');

        // Riwayat pengajuan
        Route::get('/riwayat', [PengajuanController::class, 'riwayat'])->name('riwayat');

        // Detail pengajuan
        Route::get('/{id}', [PengajuanController::class, 'show'])->name('show');

        // Download dokumen
        Route::get('/{id}/download/{type}', [PengajuanController::class, 'downloadDocument'])->name('download');
    });
});

// Profile Routes
// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

    // Pengajuan Management
    Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\PengajuanController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\PengajuanController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [App\Http\Controllers\Admin\PengajuanController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [App\Http\Controllers\Admin\PengajuanController::class, 'reject'])->name('reject');
        Route::get('/{id}/download/{type}', [App\Http\Controllers\Admin\PengajuanController::class, 'downloadDocument'])->name('download');
    });
});
