<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\AdminController;

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// Route::get('/test', function() {
//     return ['status' => 'ok'];
// });


// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // User tickets
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::post('/tickets', [TicketController::class, 'store']);
    Route::put('/tickets/{ticket}', [TicketController::class, 'update']);
    Route::put('/tickets/{ticket}/close', [TicketController::class, 'close']);

    // Replies
    Route::post('/tickets/{ticket}/reply', [ReplyController::class, 'store']);

    // Admin
    Route::get('/admin/tickets', [AdminController::class, 'allTickets']);
    Route::put('/admin/tickets/{ticket}/status', [AdminController::class, 'updateStatus']);
});
