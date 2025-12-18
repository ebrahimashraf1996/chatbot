<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ServiceNumber\ServiceNumberStatusEnum;

class ServiceNumber extends Model
{


    protected $fillable = [
        'flow_id', 'name', 'phone_number', 'service_type', 'config', 'status'
    ];

    protected $casts = [
        'status' => ServiceNumberStatusEnum::class,
        'config' => 'array'

    ];

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function flow() {
        return $this->belongsTo(Flow::class, 'flow_id');
    }

}
