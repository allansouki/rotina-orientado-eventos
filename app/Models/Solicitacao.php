<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitacao extends Model
{
    protected $table = 'solicitacao';
    protected $primaryKey = 'NUMERO';
    public $timestamps = false;

    protected $fillable = [
        'chassis',
        'dt_entrada',
        'data_limite',
        'dt_ultimo_contato',
        'tp_solicitacao',
        'DT_ENVIO',
        'TECNICO',
        'apolice',
        'NOME_CLIENTE',
        'PLACA',
        'motivo',
        'EMPRESA',
        'sucursal',
        'EQUIPTO',
        'USUARIO_MANUTENCAO',
        'USUARIO_ABERTURA',
        'LOCAL_INSTALACAO',
        'COD_CLIENTE',
        'SOLICITADO',
        'GARANTIA',
        'OBS',
        'email_corretor',
        'DATA',
        'baixa',
        'DT_FECHAMENTO',
    ];

    public function veiculo()
    {
        return $this->belongsTo(Veiculo::class, 'chassis', 'CHASSIS');
    }

    public function os()
    {
        return $this->hasOne(Os::class, 'chassis', 'chassis');
    }
}
