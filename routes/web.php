<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Halaman utama langsung redirect ke login
Route::get('/', fn() => redirect('/login'));

// Route login & logout
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Route CRUD — hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
});
