<?php

namespace Database\Seeders;

use App\Models\Os;
use App\Models\Veiculo;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class OsSeeder extends Seeder
{
    public function run(): void
    {
        $faker    = Faker::create('pt_BR');
        $chassis  = Veiculo::pluck('CHASSIS')->toArray();
        $cidades  = ['São Paulo', 'Rio de Janeiro', 'Belo Horizonte', 'Curitiba', 'Salvador', 'Fortaleza', 'Campinas', 'Manaus'];
        $operacoes = ['INSTALACAO', 'REINSTALACAO', 'MANUTENCAO', 'RETIRADA'];
        $situacoes = ['Aguardando peça', 'Em andamento', 'Reagendado', 'Cancelado pelo cliente'];

        $os = [];

        foreach ($chassis as $chassi) {
            $quantidade = 1;

            for ($i = 0; $i < $quantidade; $i++) {
                $baixa   = $faker->randomElement(['N', 'N', 'S', 'S', 'S']); // maioria baixada p/ testar
                $dataOs  = $faker->dateTimeBetween('-6 months', '-7 days');

                $os[] = [
                    'SERIE'         => $faker->numerify('###'),
                    'NOMECLI'       => $faker->name(),
                    'DISPOSITIVO'   => strtoupper($faker->bothify('TK-######')),
                    'LOCAL'         => $faker->randomElement($cidades),
                    'PLACA'         => strtoupper($faker->bothify('???-####')),
                    'chassis'       => $chassi,
                    'apolice'       => strtoupper($faker->bothify('???-####-###')),
                    'DATA_OS'       => $dataOs->format('Y-m-d H:i:s'),
                    'SITUACAO'      => $baixa === 'S' ? 'Instalação concluída' : $faker->randomElement($situacoes),
                    'BAIXA'         => $baixa,
                    'operacao_os'   => $faker->randomElement($operacoes),
                    'nometec'       => $faker->name(),
                    'local_inst'    => $faker->randomElement(['P', 'V']),
                    'DATA_INCLUSAO' => $dataOs->format('Y-m-d H:i:s'),
                    'distancia'     => $faker->randomFloat(2, 0, 80),
                    'cod_operador'  => $faker->numberBetween(1, 30),
                ];
            }
        }

        Os::insert($os);
    }
}
