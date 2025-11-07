<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Flow\FlowStatusEnum;

class Flow extends Model
{


    protected $fillable = [
         'name', 'description', 'status'
    ];

    protected $casts = [
        'status' => FlowStatusEnum::class
    ];



    public function firstStep()
    {
        return $this->hasOne(FlowStep::class, 'flow_id');
    }
    public function steps()
    {
        return $this->hasMany(FlowStep::class);
    }
}
