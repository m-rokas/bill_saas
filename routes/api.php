<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InvoiceApiController;
use App\Http\Controllers\Api\ClientApiController;

// API v1 Routes (Business plan only)
Route::prefix('v1')->middleware(['api.auth'])->group(function () {
    // Invoices
    Route::get('/invoices', [InvoiceApiController::class, 'index']);
    Route::get('/invoices/{id}', [InvoiceApiController::class, 'show']);
    Route::post('/invoices', [InvoiceApiController::class, 'store']);

    // Clients
    Route::get('/clients', [ClientApiController::class, 'index']);
    Route::get('/clients/{id}', [ClientApiController::class, 'show']);
    Route::post('/clients', [ClientApiController::class, 'store']);
});
