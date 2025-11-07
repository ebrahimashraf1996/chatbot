<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Flow\FlowStepExpectedAnswerTypeEnum;

class FlowStep extends Model
{


    protected $fillable = [
        'flow_id',
        'next_step_id',
        'expected_answer_type',
        'question_text',
        'is_start',
        'is_end'
    ];

    protected $casts = [
        'expected_answer_type' => FlowStepExpectedAnswerTypeEnum::class,
        'is_start' => 'boolean',
        'is_end' => 'boolean',
    ];

    public function flow()
    {
        return $this->belongsTo(Flow::class);
    }

    public function nextStep()
    {
        return $this->belongsTo(FlowStep::class, 'next_step_id');
    }

    public function answers() {
        return $this->hasMany(Answer::class, 'flow_step_id');
    }
    public function actions() {
        return $this->hasMany(FlowStepAction::class, 'flow_step_id');
    }

}
