<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Http\Requests\WhatsappWebhookRequest;
use App\Jobs\ProcessWhatsappMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class WhatsappWebhookController extends Controller
{

    /**
     * Handle incoming WhatsApp webhook
     *
     * Dispatches message processing to queue for async handling
     *
     * @param WhatsappWebhookRequest $request
     * @return JsonResponse
     */
    public function handle(WhatsappWebhookRequest $request): JsonResponse
    {
        // Extract validated data
        $data = $request->validated();
        $clientPhone = $data['data']['from'];
        $ourPhone = $data['data']['to'];
        $body = $data['data']['body'];

        Log::info("📩 Webhook received from {$clientPhone}");

        // Dispatch job to queue for async processing
        ProcessWhatsappMessage::dispatch(
            $clientPhone,
            $ourPhone,
            $body,
            $data['data'] ?? [] // Pass all metadata
        )->onQueue('whatsapp');

        // Return immediately to prevent webhook timeout
        return response()->json([
            'status' => 'queued',
            'message' => 'Message queued for processing'
        ], 200);
    }
}
