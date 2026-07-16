<?php

use App\Http\Controllers\FlowBuilderController;
use App\Models\Flow;
use App\Models\FlowStep;
use Illuminate\Support\Facades\Route;
use Twilio\TwiML\MessagingResponse;
use Twilio\Rest\Client;

// Flow Builder
Route::get('/flow-builder', [FlowBuilderController::class, 'index'])->name('flow-builder');

