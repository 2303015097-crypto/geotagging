<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsenController;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Psr\Http\Message\ServerRequestInterface;
use Illuminate\Http\Request;

// 🔹 Endpoint untuk proses absensi
Route::post('/absen', [AbsenController::class, 'absen']);

// 🔹 Endpoint untuk ambil daftar pegawai (dropdown)
Route::get('/pegawais', [AbsenController::class, 'getPegawais']);

// 🔸 (Opsional) OAuth2 jika nanti kamu aktifkan Passport
// Route::post('/oauth/token', [AccessTokenController::class, 'issueToken'])
//     ->name('passport.token')
//     ->middleware(['throttle', 'api']);
