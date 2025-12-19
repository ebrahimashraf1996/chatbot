<?php

namespace App\DTOs;

class ValidationResult
{
    public function __construct(
        public readonly bool $isValid,
        public readonly ?string $errorMessage = null,
        public readonly array $validationErrors = []
    ) {}

    public static function valid(): self
    {
        return new self(isValid: true);
    }

    public static function invalid(string $errorMessage, array $validationErrors = []): self
    {
        return new self(
            isValid: false,
            errorMessage: $errorMessage,
            validationErrors: $validationErrors
        );
    }
}
