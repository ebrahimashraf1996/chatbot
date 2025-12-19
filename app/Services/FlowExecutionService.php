<?php

namespace App\Services;

use App\DTOs\FlowExecutionResult;
use App\Enums\Flow\FlowStepExpectedAnswerTypeEnum;
use App\Models\Conversation;
use App\Models\FlowStep;
use Illuminate\Support\Facades\Log;

class FlowExecutionService
{
    public function __construct(
        private AnswerValidationService $validator,
        private ActionExecutorService $actionExecutor,
        private ConversationService $conversationService
    ) {}

    /**
     * Process incoming user message
     *
     * @param Conversation $conversation
     * @param string $userMessage
     * @return FlowExecutionResult
     */
    public function processMessage(Conversation $conversation, string $userMessage): FlowExecutionResult
    {
        try {
            $currentStep = $conversation->currentStep;

            if (!$currentStep) {
                return FlowExecutionResult::failed('Current step not found');
            }

            // Validate user answer
            $validationResult = $this->validator->validate($currentStep, $userMessage);

            if (!$validationResult->isValid) {
                Log::warning('Answer validation failed', [
                    'conversation_id' => $conversation->id,
                    'step_id' => $currentStep->id,
                    'user_message' => $userMessage
                ]);

                return FlowExecutionResult::failed($validationResult->errorMessage);
            }

            // Execute step actions (if any)
            if ($currentStep->actions && $currentStep->actions->isNotEmpty()) {
                $this->actionExecutor->executeActions(
                    $currentStep->actions,
                    $conversation,
                    $userMessage
                );
            }

            // Determine next step
            $nextStep = $this->determineNextStep($currentStep, $userMessage);

            // Check if conversation should end
            if (!$nextStep || $nextStep->is_end) {
                $endMessage = $nextStep?->question_text ?? '✅ شكرًا، تم إنهاء المحادثة.';
                return FlowExecutionResult::ended($endMessage);
            }

            // Generate bot response for next step
            $botResponse = $this->generateBotResponse($nextStep, false);

            return FlowExecutionResult::success($nextStep, $botResponse, false);

        } catch (\Exception $e) {
            Log::error('Flow execution error', [
                'conversation_id' => $conversation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return FlowExecutionResult::failed('حدث خطأ في معالجة الرسالة. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Determine the next step based on current step and user answer
     *
     * @param FlowStep $currentStep
     * @param string $userMessage
     * @return FlowStep|null
     */
    public function determineNextStep(FlowStep $currentStep, string $userMessage): ?FlowStep
    {
        // For Choice type, route based on selected answer
        if ($currentStep->expected_answer_type === FlowStepExpectedAnswerTypeEnum::Choice) {
            $selectedAnswer = $currentStep->answers
                ->where('answer_value', $userMessage)
                ->first();

            if ($selectedAnswer && $selectedAnswer->next_step_id) {
                return FlowStep::with(['answers', 'actions' => function ($query) {
                    $query->where('is_active', true)->orderBy('order');
                }])->find($selectedAnswer->next_step_id);
            }
        }

        // For other types, use the step's next_step_id (linear flow)
        if ($currentStep->next_step_id) {
            return FlowStep::with(['answers', 'actions' => function ($query) {
                $query->where('is_active', true)->orderBy('order');
            }])->find($currentStep->next_step_id);
        }

        // No next step found (end of flow)
        return null;
    }

    /**
     * Generate bot response message
     *
     * @param FlowStep $step
     * @param bool $isFirstStep
     * @return string
     */
    public function generateBotResponse(FlowStep $step, bool $isFirstStep = false): string
    {
        $message = $step->question_text . "\n";

        // For Choice type, append available options
        if ($step->expected_answer_type === FlowStepExpectedAnswerTypeEnum::Choice) {
            foreach ($step->answers as $answer) {
                $message .= "{$answer->answer_value} : {$answer->answer_label}\n";
            }
        }

        // Add termination instruction for first message
        if ($isFirstStep) {
            $message .= "\nيمكنك إنهاء المحادثة عن طريق إرسال كلمة \"إنهاء المحادثة\"";
        }

        return $message;
    }

    /**
     * Replace context variables in text (e.g., {context.order_no})
     *
     * @param string $text
     * @param array $context
     * @return string
     */
    public function replaceContextVariables(string $text, array $context): string
    {
        foreach ($context as $key => $value) {
            $text = str_replace("{{$key}}", $value, $text);
            $text = str_replace("{context.{$key}}", $value, $text);
        }

        return $text;
    }
}
