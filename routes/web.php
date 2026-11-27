<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ElderController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/daftar', [AuthenticatedSessionController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/pengingat-obat', 'medications')->name('medications');
    Route::view('/jadwal-kontrol', 'controls')->name('controls');
    Route::view('/pendamping', 'caregivers')->name('caregivers');
    Route::get('/profil-lansia', [ElderController::class, 'show'])->name('elder');
    Route::post('/profil-lansia', [ElderController::class, 'store'])->name('elder.store');
    Route::put('/profil-lansia', [ElderController::class, 'update'])->name('elder.update');

    Route::view('/pengingat-obat/{id}/ubah', 'medications-edit')->name('medications.edit');
    Route::view('/jadwal-kontrol/{id}/ubah', 'controls-edit')->name('controls.edit');
    Route::view('/pendamping/{id}', 'caregiver-detail')->name('caregivers.show');
    Route::view('/profil-akun', 'account')->name('account');
    Route::view('/anggota-keluarga', 'family')->name('family');
    Route::view('/tentang', 'about')->name('about');
    Route::view('/bantuan', 'help')->name('help');
});
