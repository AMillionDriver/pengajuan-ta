<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengajuanTaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PengajuanTaController::class, 'index'])->name('dashboard');

    // Mahasiswa
    Route::post('/pengajuan-ta', [PengajuanTaController::class, 'store'])->name('pengajuan.store');
    Route::delete('/pengajuan-ta/{pengajuanTa}', [PengajuanTaController::class, 'destroy'])->name('pengajuan.destroy');

    // Dosen
    Route::get('/dosen/pengajuan-ta/{pengajuanTa}', [PengajuanTaController::class, 'show'])->name('dosen.pengajuan.show');
    Route::patch('/dosen/pengajuan-ta/{pengajuanTa}', [PengajuanTaController::class, 'updateStatus'])->name('dosen.pengajuan.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
