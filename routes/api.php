<?php

use App\Http\Controllers\ConversationController;
use Illuminate\Support\Facades\Route;

Route::get('/conversations', [ConversationController::class, 'index']);
Route::post('/conversations', [ConversationController::class, 'store']);
Route::put('/conversations/{id}', [ConversationController::class, 'update']);
