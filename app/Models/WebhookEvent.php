<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    protected $table = 'webhook_events';

    protected $fillable = [
        'insurer_code',
        'order_id',
        'event_type',
        'status',
        'chassis',
        'apolice',
        'payload',
        'attempts_count',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function cia()
    {
        return $this->belongsTo(Cia::class, 'insurer_code', 'codigo');
    }

    public function attempts()
    {
        return $this->hasMany(WebhookAttempt::class, 'webhook_event_id');
    }
}
