<?php

namespace App\Http\Controllers\Webhook;

use App\Enums\Conversation\ConversationStatusEnum;
use App\Enums\ServiceNumber\ServiceNumberStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\WhatsappWebhookRequest;
use App\Models\Message;
use App\Models\ServiceNumber;
use App\Services\ConversationService;
use App\Services\FlowExecutionService;
use App\Services\WhatsappMessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class WhatsappWebhookController extends Controller
{
    public function __construct(
        private ConversationService $conversationService,
        private FlowExecutionService $flowExecutionService,
        private WhatsappMessageService $whatsappService
    ) {}

    /**
     * Handle incoming WhatsApp webhook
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

        Log::info("📩 Message from {$clientPhone}: {$body}");

        try {
            // Find service number
            $serviceNumber = $this->findServiceNumber($ourPhone);

            if (!$serviceNumber) {
                Log::warning("Service number not found", ['phone' => $ourPhone]);
                return response()->json(['status' => 'ignored', 'reason' => 'service_number_not_found'], 200);
            }

            // Check for conversation termination
            if ($body === 'إنهاء المحادثة') {
                return $this->handleConversationTermination($clientPhone, $serviceNumber->id);
            }

            // Find or create conversation
            $conversation = $this->conversationService->findActiveConversation($clientPhone, $serviceNumber->id);

            if (!$conversation) {
                return $this->handleNewConversation($clientPhone, $serviceNumber, $body);
            }

            // Process message through flow
            return $this->handleActiveConversation($conversation, $clientPhone, $body);

        } catch (\Exception $e) {
            Log::error('Webhook error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal processing error'
            ], 200);
        }
    }

    /**
     * Find service number by phone
     *
     * @param string $phone
     * @return ServiceNumber|null
     */
    private function findServiceNumber(string $phone): ?ServiceNumber
    {
        return ServiceNumber::with('flow')
            ->where('phone_number', $phone)
            ->where('status', ServiceNumberStatusEnum::Active)
            ->first();
    }

    /**
     * Handle conversation termination
     *
     * @param string $clientPhone
     * @param int $serviceNumberId
     * @return JsonResponse
     */
    private function handleConversationTermination(string $clientPhone, int $serviceNumberId): JsonResponse
    {
        $conversation = $this->conversationService->findActiveConversation($clientPhone, $serviceNumberId);

        if ($conversation) {
            $this->conversationService->finishConversation($conversation, ConversationStatusEnum::Finished);
        }

        $message = "✅ شكرًا، تم إنهاء المحادثة.";
        $this->whatsappService->sendMessage($clientPhone, $message);

        return response()->json(['status' => 'conversation_terminated'], 200);
    }

    /**
     * Handle new conversation
     *
     * @param string $clientPhone
     * @param ServiceNumber $serviceNumber
     * @param string $body
     * @return JsonResponse
     */
    private function handleNewConversation(string $clientPhone, ServiceNumber $serviceNumber, string $body): JsonResponse
    {
        try {
            $conversation = $this->conversationService->startNewConversation($clientPhone, $serviceNumber);

            $botResponse = $this->flowExecutionService->generateBotResponse(
                $conversation->currentStep,
                true // is first step
            );

            // Send welcome message
            $this->whatsappService->sendMessage($clientPhone, $botResponse);

            // Log first message
            Message::create([
                'conversation_id' => $conversation->id,
                'step_id' => $conversation->current_step_id,
                'user_message' => $body,
                'bot_response' => $botResponse,
            ]);

            return response()->json(['status' => 'conversation_started'], 200);

        } catch (\Exception $e) {
            Log::error('Failed to start conversation', [
                'client_phone' => $clientPhone,
                'service_number_id' => $serviceNumber->id,
                'error' => $e->getMessage()
            ]);

            $errorMessage = "❌ عذراً، حدث خطأ في بدء المحادثة.";
            $this->whatsappService->sendMessage($clientPhone, $errorMessage);

            return response()->json(['status' => 'error', 'message' => 'conversation_start_failed'], 200);
        }
    }

    /**
     * Handle active conversation
     *
     * @param mixed $conversation
     * @param string $clientPhone
     * @param string $body
     * @return JsonResponse
     */
    private function handleActiveConversation($conversation, string $clientPhone, string $body): JsonResponse
    {
        // Process message through flow execution service
        $result = $this->flowExecutionService->processMessage($conversation, $body);

        // Send bot response
        $this->whatsappService->sendMessage($clientPhone, $result->botResponse);

        // Log message
        Message::create([
            'conversation_id' => $conversation->id,
            'step_id' => $conversation->current_step_id,
            'user_message' => $body,
            'bot_response' => $result->botResponse,
        ]);

        // Update conversation if successful
        if ($result->success && $result->nextStep) {
            $this->conversationService->updateConversationStep($conversation, $result->nextStep);
        }

        // Finish conversation if ended
        if ($result->conversationEnded) {
            $this->conversationService->finishConversation($conversation, ConversationStatusEnum::Finished);
        }

        return response()->json([
            'status' => $result->success ? 'processed' : 'validation_failed',
            'conversation_ended' => $result->conversationEnded
        ], 200);
    }
}
