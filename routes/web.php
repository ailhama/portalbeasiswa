<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeasiswaController;

Route::get('/', [BeasiswaController::class, 'index'])->name('beasiswa.portal');
Route::post('/cek-nim', [BeasiswaController::class, 'cekNim'])->name('beasiswa.cekNim');
Route::get('/form/{id}', [BeasiswaController::class, 'form'])->name('beasiswa.form');
Route::post('/daftar/{id}', [BeasiswaController::class, 'daftar'])->name('beasiswa.daftar');
Route::get('/hasil/{id}', [BeasiswaController::class, 'hasil'])->name('beasiswa.hasil');
