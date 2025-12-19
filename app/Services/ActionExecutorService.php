<?php

namespace App\Services;

use App\DTOs\ActionExecutionResult;
use App\Enums\Conversation\ConversationStatusEnum;
use App\Enums\Flow\FlowStepActionTypeEnum;
use App\Models\Conversation;
use App\Models\FlowStepAction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ActionExecutorService
{
    public function __construct(
        private ConversationService $conversationService
    ) {}

    /**
     * Execute multiple actions in order
     *
     * @param Collection $actions
     * @param Conversation $conversation
     * @param string $userMessage
     * @return void
     */
    public function executeActions(Collection $actions, Conversation $conversation, string $userMessage): void
    {
        $activeActions = $actions->where('is_active', true)->sortBy('order');

        foreach ($activeActions as $action) {
            $this->execute($action, $conversation, $userMessage);
        }
    }

    /**
     * Execute a single action
     *
     * @param FlowStepAction $action
     * @param Conversation $conversation
     * @param string $userMessage
     * @return ActionExecutionResult
     */
    public function execute(FlowStepAction $action, Conversation $conversation, string $userMessage): ActionExecutionResult
    {
        Log::info('Executing action', [
            'action_id' => $action->id,
            'action_type' => $action->action_type->value,
            'conversation_id' => $conversation->id
        ]);

        return match ($action->action_type) {
            FlowStepActionTypeEnum::SetVariable => $this->executeSetVariable($action, $conversation, $userMessage),
            FlowStepActionTypeEnum::ApiCall => $this->executeApiCall($action, $conversation),
            FlowStepActionTypeEnum::SendEmail => $this->executeSendEmail($action, $conversation),
            FlowStepActionTypeEnum::SendSms => $this->executeSendSms($action, $conversation),
        };
    }

    /**
     * Execute SetVariable action - stores user response in context
     *
     * @param FlowStepAction $action
     * @param Conversation $conversation
     * @param string $value
     * @return ActionExecutionResult
     */
    private function executeSetVariable(FlowStepAction $action, Conversation $conversation, string $value): ActionExecutionResult
    {
        $config = $action->action_config;

        if (empty($config['key'])) {
            Log::warning('SetVariable action missing key', ['action_id' => $action->id]);
            return ActionExecutionResult::failed('Variable key not configured');
        }

        $this->conversationService->updateContext($conversation, $config['key'], $value);

        Log::info('Variable set successfully', [
            'action_id' => $action->id,
            'key' => $config['key'],
            'conversation_id' => $conversation->id
        ]);

        return ActionExecutionResult::success();
    }

    /**
     * Execute ApiCall action - makes HTTP request to external API
     *
     * @param FlowStepAction $action
     * @param Conversation $conversation
     * @return ActionExecutionResult
     */
    private function executeApiCall(FlowStepAction $action, Conversation $conversation): ActionExecutionResult
    {
        $config = $action->action_config;
        $context = $conversation->context ?? [];

        if (empty($config['api_url'])) {
            Log::error('ApiCall action missing URL', ['action_id' => $action->id]);
            return ActionExecutionResult::failed('API URL not configured');
        }

        // Build payload by replacing context.* with actual values
        $payload = $this->buildApiPayload($config['body'] ?? [], $context);

        try {
            $response = Http::timeout(30)
                ->retry($action->max_retries, $action->retry_delay * 1000)
                ->post($config['api_url'], $payload);

            if ($response->successful()) {
                $responseData = $response->json();

                // Store response in context if configured
                if (!empty($config['store_response_in']['key'])) {
                    $this->conversationService->updateContext(
                        $conversation,
                        $config['store_response_in']['key'],
                        $responseData
                    );
                }

                Log::info('API call succeeded', [
                    'action_id' => $action->id,
                    'url' => $config['api_url'],
                    'status' => $response->status()
                ]);

                return ActionExecutionResult::success($responseData);
            }

            throw new \Exception("API returned status {$response->status()}");

        } catch (\Exception $e) {
            Log::error('API call failed', [
                'action_id' => $action->id,
                'url' => $config['api_url'],
                'error' => $e->getMessage()
            ]);

            // Mark conversation as failed for critical API calls
            $this->conversationService->finishConversation(
                $conversation,
                ConversationStatusEnum::Failed
            );

            return ActionExecutionResult::failed($e->getMessage());
        }
    }

    /**
     * Execute SendEmail action
     *
     * @param FlowStepAction $action
     * @param Conversation $conversation
     * @return ActionExecutionResult
     */
    private function executeSendEmail(FlowStepAction $action, Conversation $conversation): ActionExecutionResult
    {
        $config = $action->action_config;
        $context = $conversation->context ?? [];

        if (empty($config['email']) || empty($config['subject']) || empty($config['message'])) {
            Log::warning('SendEmail action incomplete configuration', ['action_id' => $action->id]);
            return ActionExecutionResult::failed('Email configuration incomplete');
        }

        try {
            $subject = $this->replaceVariables($config['subject'], $context);
            $message = $this->replaceVariables($config['message'], $context);

            Mail::raw($message, function ($mail) use ($config, $subject) {
                $mail->to($config['email'])
                    ->subject($subject);
            });

            Log::info('Email sent successfully', [
                'action_id' => $action->id,
                'to' => $config['email'],
                'conversation_id' => $conversation->id
            ]);

            return ActionExecutionResult::success();

        } catch (\Exception $e) {
            Log::error('Email send failed', [
                'action_id' => $action->id,
                'error' => $e->getMessage()
            ]);

            return ActionExecutionResult::failed($e->getMessage());
        }
    }

    /**
     * Execute SendSms action
     *
     * @param FlowStepAction $action
     * @param Conversation $conversation
     * @return ActionExecutionResult
     */
    private function executeSendSms(FlowStepAction $action, Conversation $conversation): ActionExecutionResult
    {
        $config = $action->action_config;
        $context = $conversation->context ?? [];

        if (empty($config['phone_number']) || empty($config['message'])) {
            Log::warning('SendSms action incomplete configuration', ['action_id' => $action->id]);
            return ActionExecutionResult::failed('SMS configuration incomplete');
        }

        try {
            $message = $this->replaceVariables($config['message'], $context);

            // TODO: Implement actual SMS sending (Twilio, etc.)
            // For now, just log the action
            Log::info('SMS action triggered', [
                'action_id' => $action->id,
                'to' => $config['phone_number'],
                'message' => $message,
                'conversation_id' => $conversation->id
            ]);

            return ActionExecutionResult::success();

        } catch (\Exception $e) {
            Log::error('SMS send failed', [
                'action_id' => $action->id,
                'error' => $e->getMessage()
            ]);

            return ActionExecutionResult::failed($e->getMessage());
        }
    }

    /**
     * Build API payload by replacing context variables
     *
     * @param array $bodyConfig
     * @param array $context
     * @return array
     */
    private function buildApiPayload(array $bodyConfig, array $context): array
    {
        $payload = [];

        foreach ($bodyConfig as $key => $value) {
            if (is_string($value) && str_starts_with($value, 'context.')) {
                $contextKey = str_replace('context.', '', $value);
                $payload[$key] = $context[$contextKey] ?? null;
            } else {
                $payload[$key] = $value;
            }
        }

        return $payload;
    }

    /**
     * Replace context variables in text (e.g., {variable_name} or {context.variable_name})
     *
     * @param string $template
     * @param array $context
     * @return string
     */
    private function replaceVariables(string $template, array $context): string
    {
        foreach ($context as $key => $value) {
            $template = str_replace("{{$key}}", $value, $template);
            $template = str_replace("{context.{$key}}", $value, $template);
        }

        return $template;
    }
}
