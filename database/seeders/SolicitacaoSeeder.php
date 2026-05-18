<?php

namespace Database\Seeders;

use App\Models\Os;
use App\Models\Solicitacao;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class SolicitacaoSeeder extends Seeder
{
    public function run(): void
    {
        $faker         = Faker::create('pt_BR');
        $tiposSolicitacao = ['Instalação', 'Reinstalação', 'Manutenção', 'Retirada'];
        $solicitacoes  = [];

        $osRecords = Os::all(['NUMERO', 'chassis', 'NOMECLI', 'PLACA', 'apolice', 'DISPOSITIVO', 'LOCAL', 'nometec', 'BAIXA']);

        foreach ($osRecords as $os) {
            $isBaixada   = $os->BAIXA === 'S';
            $isCancelada = !$isBaixada && $faker->boolean(15); // 15% das abertas vira cancelada

            $dtEntrada    = $faker->dateTimeBetween('-6 months', '-1 month');
            $dtFechamento = $isBaixada
                ? $faker->dateTimeBetween('-1 month', 'now')
                : null;

            $solicitacoes[] = [
                'chassis'            => $os->chassis,
                'dt_entrada'         => $dtEntrada->format('Y-m-d H:i:s'),
                'data_limite'        => $faker->dateTimeBetween($dtEntrada, '+30 days')->format('Y-m-d'),
                'dt_ultimo_contato'  => $faker->dateTimeBetween($dtEntrada, 'now')->format('Y-m-d H:i:s'),
                'tp_solicitacao'     => $faker->randomElement($tiposSolicitacao),
                'DT_ENVIO'           => $dtEntrada->format('Y-m-d H:i:s'),
                'TECNICO'            => $os->nometec,
                'apolice'            => $os->apolice,
                'NOME_CLIENTE'       => $os->NOMECLI,
                'PLACA'              => $os->PLACA,
                'motivo'             => $faker->sentence(4),
                'EMPRESA'            => $faker->numberBetween(1, 29),
                'sucursal'           => $faker->numerify('SUC-###'),
                'EQUIPTO'            => $os->DISPOSITIVO,
                'USUARIO_MANUTENCAO' => 'sistema',
                'USUARIO_ABERTURA'   => 'sistema',
                'LOCAL_INSTALACAO'   => $os->LOCAL,
                'COD_CLIENTE'        => $faker->numberBetween(1000, 9999),
                'SOLICITADO'         => $isCancelada ? 'C' : ($isBaixada ? 'I' : 'E'),
                'GARANTIA'           => $faker->randomElement(['S', 'N']),
                'OBS'                => null,
                'email_corretor'     => $faker->safeEmail(),
                'DATA'               => $dtEntrada->format('Y-m-d H:i:s'),
                'baixa'              => $isBaixada ? 'S' : 'N',
                'DT_FECHAMENTO'      => $dtFechamento?->format('Y-m-d H:i:s'),
            ];
        }

        Solicitacao::insert($solicitacoes);
    }
}
