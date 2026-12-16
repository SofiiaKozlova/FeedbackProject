<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AuthController;

// Головна сторінка книги відгуків
Route::match(['GET', 'POST'], '/feedback', FeedbackController::class)
    ->name('feedback.index');

// Реєстрація
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'storeRegister'])
    ->name('register.store');

// Вхід
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'storeLogin'])
    ->name('login.store');

// Вихід
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
