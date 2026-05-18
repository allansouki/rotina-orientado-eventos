<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Os extends Model
{
    protected $table = 'os';
    protected $primaryKey = 'NUMERO';
    public $timestamps = false;

    protected $fillable = [
        'SERIE',
        'NOMECLI',
        'DISPOSITIVO',
        'LOCAL',
        'PLACA',
        'chassis',
        'apolice',
        'DATA_OS',
        'SITUACAO',
        'BAIXA',
        'operacao_os',
        'nometec',
        'local_inst',
        'DATA_INCLUSAO',
        'distancia',
        'cod_operador',
    ];

    public function veiculo()
    {
        return $this->belongsTo(Veiculo::class, 'chassis', 'CHASSIS');
    }

    public function solicitacao()
    {
        return $this->hasOne(Solicitacao::class, 'chassis', 'chassis');
    }
}
