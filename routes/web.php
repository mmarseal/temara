<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ElderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicationController;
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
    Route::get('/pengingat-obat', [MedicationController::class, 'index'])->name('medications.index');
    Route::post('/pengingat-obat', [MedicationController::class, 'store'])->name('medications.store');
    Route::get('/pengingat-obat/{medication}/ubah', [MedicationController::class, 'edit'])->name('medications.edit');
    Route::match(['put', 'patch'], '/pengingat-obat/{medication}', [MedicationController::class, 'update'])->name('medications.update');
    Route::delete('/pengingat-obat/{medication}', [MedicationController::class, 'destroy'])->name('medications.destroy');
    Route::post('/pengingat-obat/{medication}/tandai-diminum', [MedicationController::class, 'take'])->name('medications.take');
    Route::view('/jadwal-kontrol', 'controls')->name('controls');
    Route::view('/pendamping', 'caregivers')->name('caregivers');
    Route::get('/profil-lansia', [ElderController::class, 'show'])->name('elder');
    Route::post('/profil-lansia', [ElderController::class, 'store'])->name('elder.store');
    Route::put('/profil-lansia', [ElderController::class, 'update'])->name('elder.update');

    Route::view('/jadwal-kontrol/{id}/ubah', 'controls-edit')->name('controls.edit');
    Route::view('/pendamping/{id}', 'caregiver-detail')->name('caregivers.show');
    Route::view('/profil-akun', 'account')->name('account');
    Route::view('/anggota-keluarga', 'family')->name('family');
    Route::view('/tentang', 'about')->name('about');
    Route::view('/bantuan', 'help')->name('help');
});
