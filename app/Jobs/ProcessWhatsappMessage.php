<?php

namespace App\Jobs;

use App\Enums\Conversation\ConversationStatusEnum;
use App\Enums\ServiceNumber\ServiceNumberStatusEnum;
use App\Models\Message;
use App\Models\ServiceNumber;
use App\Services\ConversationService;
use App\Services\FlowExecutionService;
use App\Services\WhatsappMessageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessWhatsappMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public int $backoff = 5;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $clientPhone,
        public string $ourPhone,
        public string $messageBody,
        public array $metadata = []
    ) {}

    /**
     * Execute the job.
     */
    public function handle(
        ConversationService $conversationService,
        FlowExecutionService $flowExecutionService,
        WhatsappMessageService $whatsappService
    ): void {
        Log::info('Processing WhatsApp message', [
            'client_phone' => $this->clientPhone,
            'our_phone' => $this->ourPhone,
            'message_preview' => substr($this->messageBody, 0, 50)
        ]);

        try {
            // Find service number
            $serviceNumber = ServiceNumber::with('flow')
                ->where('phone_number', $this->ourPhone)
                ->where('status', ServiceNumberStatusEnum::Active)
                ->first();

            if (!$serviceNumber) {
                Log::warning('Service number not found', ['phone' => $this->ourPhone]);
                return;
            }

            // Check for conversation termination
            if ($this->messageBody === 'إنهاء المحادثة') {
                $this->handleConversationTermination(
                    $conversationService,
                    $whatsappService,
                    $serviceNumber->id
                );
                return;
            }

            // Find or create conversation
            $conversation = $conversationService->findActiveConversation($this->clientPhone, $serviceNumber->id);

            if (!$conversation) {
                $this->handleNewConversation(
                    $conversationService,
                    $flowExecutionService,
                    $whatsappService,
                    $serviceNumber
                );
                return;
            }

            // Process message through flow
            $this->handleActiveConversation(
                $conversationService,
                $flowExecutionService,
                $whatsappService,
                $conversation
            );

        } catch (\Exception $e) {
            Log::error('WhatsApp message processing failed', [
                'client_phone' => $this->clientPhone,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Send error message to user
            $whatsappService->sendMessage(
                $this->clientPhone,
                "❌ عذراً، حدث خطأ في معالجة رسالتك. يرجى المحاولة مرة أخرى."
            );

            throw $e;
        }
    }

    /**
     * Handle conversation termination
     */
    private function handleConversationTermination(
        ConversationService $conversationService,
        WhatsappMessageService $whatsappService,
        int $serviceNumberId
    ): void {
        $conversation = $conversationService->findActiveConversation($this->clientPhone, $serviceNumberId);

        if ($conversation) {
            $conversationService->finishConversation($conversation, ConversationStatusEnum::Finished);
        }

        $whatsappService->sendMessage(
            $this->clientPhone,
            "✅ شكرًا، تم إنهاء المحادثة."
        );
    }

    /**
     * Handle new conversation
     */
    private function handleNewConversation(
        ConversationService $conversationService,
        FlowExecutionService $flowExecutionService,
        WhatsappMessageService $whatsappService,
        ServiceNumber $serviceNumber
    ): void {
        try {
            $conversation = $conversationService->startNewConversation($this->clientPhone, $serviceNumber);

            $botResponse = $flowExecutionService->generateBotResponse(
                $conversation->currentStep,
                true
            );

            // Send welcome message
            $whatsappService->sendMessage($this->clientPhone, $botResponse);

            // Log first message
            Message::create([
                'conversation_id' => $conversation->id,
                'step_id' => $conversation->current_step_id,
                'user_message' => $this->messageBody,
                'bot_response' => $botResponse,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to start conversation', [
                'client_phone' => $this->clientPhone,
                'service_number_id' => $serviceNumber->id,
                'error' => $e->getMessage()
            ]);

            $whatsappService->sendMessage(
                $this->clientPhone,
                "❌ عذراً، حدث خطأ في بدء المحادثة."
            );

            throw $e;
        }
    }

    /**
     * Handle active conversation
     */
    private function handleActiveConversation(
        ConversationService $conversationService,
        FlowExecutionService $flowExecutionService,
        WhatsappMessageService $whatsappService,
        $conversation
    ): void {
        // Process message through flow execution service
        $result = $flowExecutionService->processMessage($conversation, $this->messageBody);

        // Send bot response
        $whatsappService->sendMessage($this->clientPhone, $result->botResponse);

        // Log message
        Message::create([
            'conversation_id' => $conversation->id,
            'step_id' => $conversation->current_step_id,
            'user_message' => $this->messageBody,
            'bot_response' => $result->botResponse,
        ]);

        // Update conversation if successful
        if ($result->success && $result->nextStep) {
            $conversationService->updateConversationStep($conversation, $result->nextStep);
        }

        // Finish conversation if ended
        if ($result->conversationEnded) {
            $conversationService->finishConversation($conversation, ConversationStatusEnum::Finished);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('WhatsApp message job failed permanently', [
            'client_phone' => $this->clientPhone,
            'our_phone' => $this->ourPhone,
            'message' => $this->messageBody,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        // Optionally send a failure notification to admin
        // Mail::to(config('mail.admin'))->send(new JobFailedNotification($exception));
    }
}
