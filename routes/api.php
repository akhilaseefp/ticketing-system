<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReplyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // User actions
    Route::post('tickets', [TicketController::class, 'store']);
    Route::put('tickets/{ticket}', [TicketController::class, 'update']);
    Route::post('tickets/{ticket}/close', [TicketController::class, 'close']);
    Route::post('tickets/{ticket}/reply', [ReplyController::class, 'store']);

    // Admin only
    Route::middleware('admin')->group(function () {
        Route::get('admin/tickets', [TicketController::class, 'index']);
        Route::post('admin/tickets/{ticket}/status', [TicketController::class, 'changeStatus']);
    });
});
