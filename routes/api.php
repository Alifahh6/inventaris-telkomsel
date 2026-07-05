<?php

use App\Http\Controllers\Api\BorrowingApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('dashboard/summary', [DashboardApiController::class, 'summary']);

    Route::apiResource('products', ProductApiController::class);

    Route::get('borrowings', [BorrowingApiController::class, 'index']);
    Route::get('borrowings/{borrowing}', [BorrowingApiController::class, 'show']);
});
