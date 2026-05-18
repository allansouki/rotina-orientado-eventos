<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cia extends Model
{
    protected $table = 'cias';
    protected $primaryKey = 'codigo';
    public $timestamps = false;

    protected $fillable = [
        'empresa',
        'dias_off',
        'dias_data_limite',
        'ativo',
        'url',
        'key_api',
    ];

    public function webhookEvents()
    {
        return $this->hasMany(WebhookEvent::class, 'insurer_code', 'codigo');
    }
}
