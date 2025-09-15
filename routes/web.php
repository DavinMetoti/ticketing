<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Feature\DashboardController;
use App\Http\Controllers\Feature\ProductController;
use App\Http\Controllers\Feature\TicketController;

Route::get('/', function () {
    return redirect('/auth/login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [ProductController::class, 'index'])->name('products');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';
