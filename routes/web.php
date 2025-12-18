<?php

use App\Models\Flow;
use App\Models\FlowStep;
use Illuminate\Support\Facades\Route;
use Twilio\TwiML\MessagingResponse;
use Twilio\Rest\Client;


//Route::get('/', function () {
//    $flow = Flow::first();
//    return $flowSteps = FlowStep::query()
//        ->with([
//            'answers',
//            'actions',
//        ])
//        ->where('flow_id', $flow->id)
//        ->orderBy('order', 'asc')
//        ->get();
//});

Route::get('/', function () {

    $json = File::get(public_path('test_data.json'));

    $data = collect(json_decode($json));

    return view('reorder', compact('data'));

});



Route::post('save-reorder', function (\Illuminate\Http\Request $request) {
    return $request;
})->name('saveReorder');

