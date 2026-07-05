<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KRSController;
use App\Http\Controllers\KRSDetailController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
    Route::get('/register', [AuthController::class, 'registerView'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class)->except('show');
    Route::resource('dosen', DosenController::class)->except('show');
    Route::resource('matakuliah', MataKuliahController::class)->except('show');
    Route::resource('jurusan', JurusanController::class)->except('show');
    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->only(['index', 'create', 'store', 'destroy']);

    Route::get('/krs', [KRSController::class, 'index'])->name('krs.index');
    Route::get('/krs/create', [KRSController::class, 'create'])->name('krs.create');
    Route::post('/krs', [KRSController::class, 'store'])->name('krs.store');
    Route::get('/krs/{krs}', [KRSController::class, 'show'])->name('krs.show');
    Route::delete('/krs/{krs}', [KRSController::class, 'destroy'])->name('krs.destroy');
    Route::patch('/krs/{krs}/detail/{detail}', [KRSDetailController::class, 'update'])
        ->name('krs.detail.update');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/krs-saya', [KRSController::class, 'index'])->name('krs.mine');
    Route::get('/krs-saya/{krs}', [KRSController::class, 'show'])->name('krs.mine.show');
});
