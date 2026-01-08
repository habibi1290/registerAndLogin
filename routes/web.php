<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\registerController;
use App\Http\Controllers\login;

Route::get('/', function () {
    return view('register');
});

Route::post('/register', [registerController::class, 'store'])->name('register.success');

Route::get('/login', function () {
    return view('loginSeite');
})->name('login');

Route::post('/login', [login::class, 'login'])->name('login.success');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard-page');
