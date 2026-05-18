<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    protected $table = 'veiculos';
    protected $primaryKey = 'CHASSIS';
    public $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'CHASSIS',
        'CODCLIENTE',
        'placa',
        'marca',
        'modelo',
        'seguradora',
        'a1',
        'a3',
        'dt_fechamento',
        'peca',
        'disp_principal',
        'contrato',
        'numero',
        'data_instalacao',
        'dt_instalacao',
        'dt_ultima_atualizacao',
    ];

    public function cia()
    {
        return $this->belongsTo(Cia::class, 'seguradora', 'empresa');
    }

    public function os()
    {
        return $this->hasMany(Os::class, 'chassis', 'CHASSIS');
    }

    public function solicitacoes()
    {
        return $this->hasMany(Solicitacao::class, 'chassis', 'CHASSIS');
    }
}
