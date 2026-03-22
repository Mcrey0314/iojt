<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Auth\Events\Login;

Route::get('/', function () {
    return view('index');
});

Route::middleware('guest')->group(function() {
    // Show login form 
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

    // Show registration form
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
});

