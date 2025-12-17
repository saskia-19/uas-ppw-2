<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\DashboardController;
use Mews\Captcha\Facades\Captcha;

//Route::get('/', [App\Http\Controllers\MainController::class, 'index'])->name('index');
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/refresh-captcha', function () {
    return response()->json([
        'captcha' => captcha_img('flat')
    ]);
})->name('captcha.refresh');

Route::prefix('/pekerjaan')->group(function () {
    Route::get('/', [App\Http\Controllers\PekerjaanController::class, 'index'])->name('pekerjaan.index');
    Route::get('/add', [App\Http\Controllers\PekerjaanController::class, 'add'])->name('pekerjaan.add');
    Route::post('insert', [App\Http\Controllers\PekerjaanController::class, 'store'])->name('pekerjaan.store');
    Route::get('edit/{id}', [App\Http\Controllers\PekerjaanController::class, 'edit'])->name('pekerjaan.edit');
    Route::put('update', [App\Http\Controllers\PekerjaanController::class, 'update'])->name('pekerjaan.update');
    Route::delete('delete', [App\Http\Controllers\PekerjaanController::class, 'destroy'])->name('pekerjaan.destroy');
});

Route::prefix('/pegawai')->group(function () {
    Route::get('/', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
});