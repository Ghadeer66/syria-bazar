<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user', [AuthController::class, 'updateProfile']);

    Route::get('/bookmarks', [\App\Http\Controllers\Api\BookmarkController::class, 'index']);
    Route::post('/bookmarks', [\App\Http\Controllers\Api\BookmarkController::class, 'store']);
    Route::delete('/bookmarks/{id}', [\App\Http\Controllers\Api\BookmarkController::class, 'destroy']);

    Route::get('/conversations', [ChatController::class, 'getConversations']);
    Route::get('/conversations/{conversation}/messages', [ChatController::class, 'getMessages']);
    Route::post('/messages', [ChatController::class, 'sendMessage']);

    Route::get('/wallet/balance', [\App\Http\Controllers\WalletController::class, 'getBalance']);
    Route::get('/wallet/transactions', [\App\Http\Controllers\WalletController::class, 'getTransactions']);

    Route::post('/assistant/chat', [\App\Http\Controllers\Api\AssistantController::class, 'chat']);
});
