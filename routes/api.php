<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::group(['middleware' => 'auth:api'], function () {
    
    Route::post('logout', [AuthController::class, 'logout']);

    Route::prefix('chat')->group(function () {
        Route::post('send', [ChatController::class, 'send']);

        Route::get('messages/{user_id}', [ChatController::class, 'getMessages']);

        Route::patch('read/{message_id}', [ChatController::class, 'markAsRead']);
    });
});
