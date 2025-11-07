<?php

namespace App\Enums\Flow;


enum FlowStepActionTypeEnum: string
{
    case SetVariable = 'set_variable';
    case ApiCall = 'api_call';
    case SendEmail = 'send_email';
    case SendSms = 'send_sms';
    public function getLabel(): ?string
    {
        return match ($this) {
            self::SetVariable => __('SetVariable'),
            self::ApiCall => __('ApiCall'),
            self::SendEmail => __('SendEmail'),
            self::SendSms => __('SendSms'),
        };
    }
}
