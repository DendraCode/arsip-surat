<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LetterController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [LetterController::class, 'dashboard'])->name('dashboard');
    Route::get('/letters/export', [LetterController::class, 'export'])->name('letters.export');
    Route::get('/letters/{letter}/download', [LetterController::class, 'download'])->name('letters.download');
    Route::resource('letters', LetterController::class)->except('show');
});
