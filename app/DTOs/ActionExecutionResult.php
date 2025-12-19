<?php

namespace App\DTOs;

class ActionExecutionResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $errorMessage = null,
        public readonly ?array $responseData = null
    ) {}

    public static function success(?array $responseData = null): self
    {
        return new self(
            success: true,
            responseData: $responseData
        );
    }

    public static function failed(string $errorMessage): self
    {
        return new self(
            success: false,
            errorMessage: $errorMessage
        );
    }
}
