<?php

use Illuminate\Support\Facades\Route;
use Modules\ClientManagement\app\Http\Controllers\ClientManagementController;

Route::prefix('client-management')->group(function () {
    Route::get('/get-clients', [
        ClientManagementController::class,
        'index',
    ]);

    Route::get('/get-client/{id}', [
        ClientManagementController::class,
        'show',
    ]);

    Route::get('/search-client', [
        ClientManagementController::class,
        'search',
    ]);

    Route::post('/create-client', [
        ClientManagementController::class,
        'store',
    ]);

    Route::put('/update-client', [
        ClientManagementController::class,
        'update',
    ]);

    Route::delete('/delete-client/{id}', [
        ClientManagementController::class,
        'destroy',
    ]);
});