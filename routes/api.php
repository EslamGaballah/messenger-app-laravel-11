<?php

use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessagesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function() {

    Route::get('conversation',[ConversationController::class, 'index']);
    Route::get('conversation/{conversation}',[ConversationController::class, 'show']);
    Route::post('conversation/{conversation}/participants',[ConversationController::class, 'addParticipants']);
    Route::delete('conversation/{conversation}/participants',[ConversationController::class, 'removeParticipants']);

    Route::get('conversation/{id}/messages',[MessagesController::class, 'index']);
    Route::post('messages',[MessagesController::class, 'store'])
        ->name('api.messages.store');
    Route::delete('messages/{id}',[MessagesController::class, 'destroy']);



});
