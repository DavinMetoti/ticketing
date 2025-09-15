<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Feature\ProductController;
use App\Http\Controllers\Feature\StageController;
use App\Http\Controllers\Feature\TicketController;

Route::middleware(['auth'])->prefix('api')->name('api.')->group(function () {
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/update', [ProductController::class, 'update'])->name('products.update');
    Route::post('/products/datatable', [ProductController::class, 'datatable'])->name('products.datatable');
    Route::post('/products/dropdown', [ProductController::class, 'dropdown'])->name('products.dropdown');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Stage Routes
    Route::post('/stages/store', [StageController::class, 'store'])->name('stages.store');
    Route::put('/stages/{id}', [StageController::class, 'update'])->name('stages.update');
    Route::delete('/stages/{id}', [StageController::class, 'destroy'])->name('stages.destroy');
    Route::post('/stages/datatable', [StageController::class, 'datatable'])->name('stages.datatable');

    // Ticket Routes
    Route::post('/tickets/store', [TicketController::class, 'store'])->name('tickets.store');
    Route::put('/tickets/{id}', [TicketController::class, 'update'])->name('tickets.update');
    Route::delete('/tickets/{id}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    Route::post('/tickets/datatable', [TicketController::class, 'datatable'])->name('tickets.datatable');
});

