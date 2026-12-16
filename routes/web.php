<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KamarController;

// Halaman Frontend Publik (Tanpa Login)
Route::get('/', [KamarController::class, 'home'])->name('home');

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Backend (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/kamar/export-pdf', [KamarController::class, 'exportPdf'])->name('kamar.pdf');
    Route::resource('kamar', KamarController::class);
});