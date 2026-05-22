<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ── Public Landing ──────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ── Dashboard — Role-aware ──────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {    
            return app(DashboardController::class)->superAdminDashboard();
        }
        return app(DashboardController::class)->ownerDashboard();
    })->name('dashboard');

    // ── Profile ────────────────────────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Tagihan ────────────────────────────────────────────────────────────
    Route::prefix('tagihan')->name('tagihan.')->group(function () {
        Route::get('/', [TagihanController::class, 'index'])->name('index');
        Route::get('/{tagihan}', [TagihanController::class, 'show'])->name('show');
        Route::post('/{tagihan}/bayar', [TagihanController::class, 'bayar'])->name('bayar');
        Route::post('/generate', [TagihanController::class, 'generate'])->name('generate');
    });

    // ── Super Admin Pages ──────────────────────────────────────────────────
    Route::prefix('superadmin')->name('superadmin.')->middleware(['auth'])->group(function () {
        Route::get('/manajemen-owner', [SuperAdminController::class, 'manajemenOwner'])->name('manajemen-owner');
        Route::get('/monitoring-kos', [SuperAdminController::class, 'monitoringKos'])->name('monitoring-kos');
        Route::get('/monitoring-pembayaran', [SuperAdminController::class, 'monitoringPembayaran'])->name('monitoring-pembayaran');
        Route::get('/laporan-global', [SuperAdminController::class, 'globalReport'])->name('laporan-global');
    });

    // ── Owner Pages ────────────────────────────────────────────────────────
    Route::prefix('owner')->name('owner.')->middleware(['auth'])->group(function () {
        Route::get('/data-kos', [KosController::class, 'index'])->name('data-kos');
        Route::get('/data-kamar', [OwnerController::class, 'dataKamar'])->name('data-kamar');
        Route::get('/data-penghuni', [OwnerController::class, 'dataPenghuni'])->name('data-penghuni');
        Route::get('/tagihan', [OwnerController::class, 'tagihan'])->name('tagihan');
        Route::get('/pembayaran', [OwnerController::class, 'pembayaran'])->name('pembayaran');
        Route::get('/maintenance', [OwnerController::class, 'maintenance'])->name('maintenance');
        Route::get('/laporan', [OwnerController::class, 'laporan'])->name('laporan');
        Route::get('/notifikasi', [OwnerController::class, 'notifikasi'])->name('notifikasi');
        Route::get('/profil', fn () => Inertia::render('Owner/Profil'))->name('profil');
    });

});

require __DIR__.'/auth.php';
