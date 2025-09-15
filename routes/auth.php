<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::group(['middleware' => 'guest', 'prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::resource('login', LoginController::class)->only([
        'index', 'store'
    ]);

    Route::resource('register', RegisterController::class)->only([
        'index', 'store'
    ]);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});