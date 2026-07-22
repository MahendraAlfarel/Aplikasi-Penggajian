<?php

use App\Http\Controllers\DetailGajiController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KeteranganGajiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SlipGajiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('login')->middleware('guest');

Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/home', function () {
    return view('home');
})->middleware('auth');

Route::resource('/perusahaan', PerusahaanController::class)->middleware('auth');
Route::resource('/karyawan', KaryawanController::class)->middleware('auth');
Route::resource('/keterangan_gaji', KeteranganGajiController::class)->middleware('auth');
Route::resource('/slip_gaji', SlipGajiController::class)->middleware('auth');
Route::resource('/detail_gaji', DetailGajiController::class)->middleware('auth');
