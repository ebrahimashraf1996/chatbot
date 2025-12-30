<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Webhook\WhatsappWebhookController;
use App\Http\Controllers\Api\FlowController;
use App\Http\Controllers\Api\FlowStepController;
use App\Http\Controllers\Api\AnswerController;
use App\Http\Controllers\Api\ActionController;

Route::post('/webhooks/whatsapp', [WhatsappWebhookController::class, 'handle'])
    ->middleware(['throttle:60,1']); // 60 requests per minute per IP

// Flow Management API Routes
Route::prefix('flows')->middleware(['api'])->group(function () {
    // Flow CRUD
    Route::get('/', [FlowController::class, 'index']);
    Route::get('/{flow}', [FlowController::class, 'show']);
    Route::post('/', [FlowController::class, 'store']);
    Route::put('/{flow}', [FlowController::class, 'update']);
    Route::delete('/{flow}', [FlowController::class, 'destroy']);
    Route::post('/{flow}/duplicate', [FlowController::class, 'duplicate']);

    // Flow Steps
    Route::get('/{flow}/steps', [FlowStepController::class, 'index']);
    Route::post('/{flow}/steps', [FlowStepController::class, 'store']);
    Route::post('/{flow}/steps/reorder', [FlowStepController::class, 'reorder']);
});

// Flow Step Management
Route::prefix('steps')->middleware(['api'])->group(function () {
    Route::put('/{step}', [FlowStepController::class, 'update']);
    Route::delete('/{step}', [FlowStepController::class, 'destroy']);

    // Step Answers
    Route::get('/{step}/answers', [AnswerController::class, 'index']);
    Route::post('/{step}/answers', [AnswerController::class, 'store']);
    Route::post('/{step}/answers/sync', [AnswerController::class, 'sync']);

    // Step Actions
    Route::get('/{step}/actions', [ActionController::class, 'index']);
    Route::post('/{step}/actions', [ActionController::class, 'store']);
    Route::post('/{step}/actions/reorder', [ActionController::class, 'reorder']);
});

// Answer Management
Route::prefix('answers')->middleware(['api'])->group(function () {
    Route::put('/{answer}', [AnswerController::class, 'update']);
    Route::delete('/{answer}', [AnswerController::class, 'destroy']);
});

// Action Management
Route::prefix('actions')->middleware(['api'])->group(function () {
    Route::put('/{action}', [ActionController::class, 'update']);
    Route::delete('/{action}', [ActionController::class, 'destroy']);
});

