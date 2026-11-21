<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ROUTE SEMENTARA (dihapus pada M4.2 dan M7.4) 
Route::get('/', function () {
    return view('layouts.app');
})->name('shop.index');

Route::get('/admin', function () {
    return 'Dashboard admin (sementara)';
})->middleware(['auth', 'role:admin'])->name('admin.dashboard');