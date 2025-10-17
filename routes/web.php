<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route untuk halaman login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Route untuk proses login
Route::post('/Login', [AuthController::class, 'login'])->name('login.process');

// Route untuk dashboard
Route::get('/Dashboard', [AuthController::class, 'showDashboard'])->name('dashboard');

