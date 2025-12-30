<?php

namespace App\Services;

use App\Enums\Conversation\ConversationStatusEnum;
use App\Enums\Flow\FlowStatusEnum;
use App\Models\Conversation;
use App\Models\FlowStep;
use App\Models\ServiceNumber;
use Illuminate\Support\Facades\Log;

class ConversationService
{
    public function __construct(
        private FlowCacheService $cacheService
    ) {}
    /**
     * Find active conversation for a user and service number
     *
     * @param string $userPhone User's phone number
     * @param int $serviceNumberId Service number ID
     * @return Conversation|null
     */
    public function findActiveConversation(string $userPhone, int $serviceNumberId): ?Conversation
    {
        return Conversation::with([
            'currentStep.answers',
            'currentStep.nextStep',
            'currentStep.actions' => function ($query) {
                $query->where('is_active', true)->orderBy('order', 'asc');
            }
        ])
            ->where('user_phone', $userPhone)
            ->where('service_number_id', $serviceNumberId)
            ->where('status', ConversationStatusEnum::Active)
            ->latest('created_at')
            ->first();
    }

    /**
     * Start a new conversation
     *
     * @param string $userPhone User's phone number
     * @param ServiceNumber $serviceNumber Service number
     * @return Conversation
     * @throws \Exception
     */
    public function startNewConversation(string $userPhone, ServiceNumber $serviceNumber): Conversation
    {
        // Check if flow exists and is active
        if (!$serviceNumber->flow || $serviceNumber->flow->status !== FlowStatusEnum::Active) {
            throw new \Exception('No active flow configured for this service number');
        }

        // Get the first step of the flow
        $firstStep = FlowStep::where('flow_id', $serviceNumber->flow->id)
            ->where('is_start', true)
            ->with(['answers', 'actions'])
            ->first();

        if (!$firstStep) {
            throw new \Exception('Flow has no start step configured');
        }

        // Create new conversation
        $conversation = Conversation::create([
            'user_phone' => $userPhone,
            'service_number_id' => $serviceNumber->id,
            'current_step_id' => $firstStep->id,
            'status' => ConversationStatusEnum::Active,
            'context' => [],
        ]);

        // Reload with relationships
        $conversation->load(['currentStep.answers', 'currentStep.actions']);

        Log::info('New conversation started', [
            'conversation_id' => $conversation->id,
            'user_phone' => $userPhone,
            'flow_id' => $serviceNumber->flow->id,
            'first_step_id' => $firstStep->id
        ]);

        return $conversation;
    }

    /**
     * Update conversation to the next step
     *
     * @param Conversation $conversation
     * @param FlowStep $nextStep
     * @return void
     */
    public function updateConversationStep(Conversation $conversation, FlowStep $nextStep): void
    {
        $conversation->update([
            'current_step_id' => $nextStep->id
        ]);

        // Reload the current step relationship
        $conversation->load(['currentStep.answers', 'currentStep.actions']);

        Log::info('Conversation step updated', [
            'conversation_id' => $conversation->id,
            'new_step_id' => $nextStep->id
        ]);
    }

    /**
     * Update conversation context
     *
     * @param Conversation $conversation
     * @param string $key Context key
     * @param mixed $value Context value
     * @return void
     */
    public function updateContext(Conversation $conversation, string $key, mixed $value): void
    {
        $context = $conversation->context ?? [];
        $context[$key] = $value;

        $conversation->update(['context' => $context]);

        Log::debug('Conversation context updated', [
            'conversation_id' => $conversation->id,
            'key' => $key,
            'value_type' => gettype($value)
        ]);
    }

    /**
     * Finish conversation
     *
     * @param Conversation $conversation
     * @param ConversationStatusEnum $status
     * @return void
     */
    public function finishConversation(
        Conversation $conversation,
        ConversationStatusEnum $status = ConversationStatusEnum::Finished
    ): void {
        $conversation->update([
            'status' => $status,
            'finished_at' => now()
        ]);

        Log::info('Conversation finished', [
            'conversation_id' => $conversation->id,
            'status' => $status->value,
            'duration_seconds' => $conversation->created_at->diffInSeconds($conversation->finished_at)
        ]);
    }

    /**
     * Check if conversation can proceed to next step
     *
     * @param Conversation $conversation
     * @return bool
     */
    public function canProceedToNextStep(Conversation $conversation): bool
    {
        // Basic validation - can be extended
        return $conversation->status === ConversationStatusEnum::Active
            && $conversation->currentStep !== null;
    }
}
