<?php

namespace App\DTOs;

use App\Models\FlowStep;

class FlowExecutionResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?FlowStep $nextStep,
        public readonly string $botResponse,
        public readonly ?string $errorMessage = null,
        public readonly bool $conversationEnded = false
    ) {}

    public static function success(FlowStep $nextStep, string $botResponse, bool $conversationEnded = false): self
    {
        return new self(
            success: true,
            nextStep: $nextStep,
            botResponse: $botResponse,
            conversationEnded: $conversationEnded
        );
    }

    public static function ended(string $botResponse): self
    {
        return new self(
            success: true,
            nextStep: null,
            botResponse: $botResponse,
            conversationEnded: true
        );
    }

    public static function failed(string $errorMessage): self
    {
        return new self(
            success: false,
            nextStep: null,
            botResponse: $errorMessage,
            errorMessage: $errorMessage
        );
    }
}
