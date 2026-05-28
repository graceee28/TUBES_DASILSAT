<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ── Landing Page ──
Route::get('/', function () {
    return view('welcome');
});

// ── Auth Pages ──
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Protected Routes ──
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Ganti Password - GET = tampilkan form, PUT = proses
    Route::get('/password', function () {
        return view('auth.password');
    })->name('password.form');

    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');
});