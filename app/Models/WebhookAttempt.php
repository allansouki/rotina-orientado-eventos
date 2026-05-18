<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookAttempt extends Model
{
    protected $table = 'webhook_attempts';

    protected $fillable = [
        'webhook_event_id',
        'attempt_number',
        'request_payload',
        'response_status',
        'response_body',
        'error_message',
    ];

    protected $casts = [
        'request_payload' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(WebhookEvent::class, 'webhook_event_id');
    }
}
