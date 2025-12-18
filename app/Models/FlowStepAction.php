<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Flow\FlowStepActionTypeEnum;

class FlowStepAction extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'flow_step_id',
        'action_type',
        'action_config',
        'order',
        'max_retries',
        'retry_delay',
        'is_active',
    ];

    protected $casts = [
        'action_type' => FlowStepActionTypeEnum::class,
        'action_config' => 'array'
    ];
}
