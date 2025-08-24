<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotesController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register')->name('register');
    Route::post('/login', 'login')->name('login');
});

Route::middleware('auth:api')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/me', 'me')->name('auth.me');
        Route::post('/logout', 'logout')->name('auth.logout');
    });

    Route::prefix('notes')->controller(NotesController::class)->group(function () {
        Route::get('/', 'index')->name('notes');
        Route::get('/{id}', 'show')->name('show.notes');
        Route::post('/', 'store')->name('store.notes');
        Route::put('/{id}', 'update')->name('update.notes');
        Route::delete('/{id}', 'destroy')->name('delete.notes');
    });
});