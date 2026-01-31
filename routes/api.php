<?php

use Illuminate\Support\Facades\Route;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Controllers\ChatController;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Controllers\ConversationController;
use Rainwaves\LaraMessenger\Domain\Chat\Http\Controllers\MessageController;

Route::middleware(config('messengerx.middleware'))
    ->prefix(config('messengerx.route_prefix'))
    ->group(function () {
        Route::get('/sidebar', [ChatController::class, 'sidebar']);

        Route::post('/direct', [ConversationController::class, 'direct']);
        Route::post('/groups', [ConversationController::class, 'group']);

        Route::post('/conversations/{conversationId}/read', [ConversationController::class, 'markRead']);

        Route::get('/conversations/{conversationId}/messages', [MessageController::class, 'index']);
        Route::post('/conversations/{conversationId}/messages', [MessageController::class, 'store']);
    });
