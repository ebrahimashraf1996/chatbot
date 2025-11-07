<?php

namespace App\Enums\Flow;


enum AnswerStatusEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Disabled = 'disabled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Active => __('Active'),
            self::Inactive => __('Inactive'),
            self::Disabled => __('Disabled'),
        };
    }
}
