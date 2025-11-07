<?php

namespace App\Enums\Flow;


enum FlowStepTypeEnum: string
{
    case Question = 'question';
    case Action = 'action';
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Question => __('Question'),
            self::Action => __('Action'),
        };
    }
}
//set_variable, api_call, send_email, send_sms
