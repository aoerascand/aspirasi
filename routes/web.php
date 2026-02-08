<?php

use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing-page.index');
});

Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'siswa') {
            return redirect()->route('aspirasi.create');
        }
        return redirect()->route('aspirasi.index');
    })->name('dashboard');

    // --- KHUSUS STAFF & ADMIN ---
    Route::middleware(['role:staff,admin'])->group(function () {
        // Kita bedakan URL-nya agar tidak bentrok, misalnya /admin/dashboard
        Route::get('/admin/dashboard', [AspirasiController::class, 'index'])->name('aspirasi.index');
        Route::patch('/aspirasi/{id}/status', [AspirasiController::class, 'updateStatus'])->name('aspirasi.update');
    });

    // --- KHUSUS SISWA ---
    Route::middleware(['role:siswa'])->group(function () {
        Route::get('/kirim-aspirasi', [AspirasiController::class, 'create'])->name('aspirasi.create');
        Route::post('/kirim-aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
    });
    
    // --- PROFILE (Bawaan Breeze) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';