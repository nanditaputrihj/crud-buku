<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;

// Rute yang bisa diakses tanpa login
Route::get('/', function () {
    return view('welcome');
});

// Rute yang dilindungi middleware auth
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::get('/profile', [ProfileController::class, 'showProfile']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Rute CRUD Buku
Route::resource('/buku', BukuController::class);
