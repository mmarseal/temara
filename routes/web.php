<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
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

    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/pengingat-obat', 'medications')->name('medications');
    Route::view('/jadwal-kontrol', 'controls')->name('controls');
    Route::view('/pendamping', 'caregivers')->name('caregivers');
    Route::view('/profil-lansia', 'elder')->name('elder');

    Route::view('/pengingat-obat/{id}/ubah', 'medications-edit')->name('medications.edit');
    Route::view('/jadwal-kontrol/{id}/ubah', 'controls-edit')->name('controls.edit');
    Route::view('/pendamping/{id}', 'caregiver-detail')->name('caregivers.show');
    Route::view('/profil-akun', 'account')->name('account');
    Route::view('/anggota-keluarga', 'family')->name('family');
    Route::view('/tentang', 'about')->name('about');
    Route::view('/bantuan', 'help')->name('help');
});
