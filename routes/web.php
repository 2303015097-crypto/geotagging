<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLoginForm']);
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/login/sso', [AuthController::class, 'loginSSO']);
Route::get('/callback', [AuthController::class, 'callback']);

Route::post('/oauth/token', [AuthController::class, 'issueToken']);
