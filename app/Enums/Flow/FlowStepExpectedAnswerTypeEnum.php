<?php

namespace App\Enums\Flow;


enum FlowStepExpectedAnswerTypeEnum: string
{
    case Text = 'text';
    case Number = 'number';
    case Choice = 'choice';
    case MultiChoices = 'multi_choice';
    case Date = 'date';
    case Time = 'time';
    case Phone = 'phone';
    case Url = 'url';
    case Location = 'location';
    case File = 'file';
    case End = 'end';
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Text => __('Text'),
            self::Number => __('Number'),
            self::Choice => __('Choice'),
            self::MultiChoices => __('MultiChoices'),
            self::Date => __('Date'),
            self::Time => __('Time'),
            self::Phone => __('Phone'),
            self::Url => __('Url'),
            self::Location => __('Location'),
            self::File => __('File'),
            self::End => __('End'),
        };
    }
}
