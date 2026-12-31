<?php

use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kriterias', KriteriaController::class)->except(['show']);

    Route::delete('/alternatif/destroy-all', [AlternatifController::class, 'destroyAll'])
        ->name('alternatif.destroyAll');
    Route::resource('alternatif', AlternatifController::class)->except(['show']);

    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');

    Route::get('/perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan.index');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::get('/users', [AuthController::class, 'usersIndex'])->name('users.index');
    Route::post('/users', [AuthController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [AuthController::class, 'destroyUser'])->name('users.destroy');

    Route::get('/import', [ImportController::class, 'index'])->name('import.index');
    Route::get('/import/template', [ImportController::class, 'template'])->name('import.template');
    Route::post('/import/preview', [ImportController::class, 'preview'])->name('import.preview');
    Route::post('/import', [ImportController::class, 'store'])->name('import.store');

    Route::get('/perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan.index');
    Route::post('/perhitungan/proses', [PerhitunganController::class, 'proses'])->name('perhitungan.proses');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.exportCsv');
    Route::get('/laporan/print', [LaporanController::class, 'printView'])->name('laporan.print');
});