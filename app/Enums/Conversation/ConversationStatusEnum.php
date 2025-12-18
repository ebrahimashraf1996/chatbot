<?php

namespace App\Enums\Conversation;


enum ConversationStatusEnum: string
{
    case Active = 'active';
    case Finished = 'finished';
    case Abandoned = 'abandoned';
    case Failed = 'failed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Active => __('Active'),
            self::Finished => __('Finished'),
            self::Abandoned => __('Abandoned'),
            self::Failed => __('Failed'),
        };
    }
}
