<?php

use App\Models\Flow;
use App\Models\FlowStep;
use Illuminate\Support\Facades\Route;
use Twilio\TwiML\MessagingResponse;
use Twilio\Rest\Client;


Route::get('/', function () {
    $flow = Flow::first();
    return $flowSteps = FlowStep::query()
        ->with([
            'answers',
            'actions',
        ])
        ->where('flow_id', $flow->id)
        ->orderBy('order', 'asc')
        ->get();
});
