<?php

namespace Database\Seeders;

use App\Models\Cia;
use App\Models\Veiculo;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class VeiculosSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('pt_BR');

        $seguradoras = Cia::where('ativo', 'S')->pluck('empresa')->toArray();

        $marcasModelos = [
            'VOLKSWAGEN' => ['GOL', 'POLO', 'VIRTUS', 'T-CROSS', 'TIGUAN'],
            'CHEVROLET'  => ['ONIX', 'TRACKER', 'S10', 'MONTANA', 'EQUINOX'],
            'FIAT'       => ['ARGO', 'PULSE', 'TORO', 'CRONOS', 'FASTBACK'],
            'HYUNDAI'    => ['HB20', 'CRETA', 'TUCSON', 'SANTA FE', 'I30'],
            'TOYOTA'     => ['COROLLA', 'HILUX', 'YARIS', 'RAV4', 'SW4'],
            'HONDA'      => ['CIVIC', 'HR-V', 'CR-V', 'FIT', 'WR-V'],
            'JEEP'       => ['COMPASS', 'RENEGADE', 'COMMANDER', 'GLADIATOR'],
            'RENAULT'    => ['KWID', 'SANDERO', 'LOGAN', 'DUSTER', 'CAPTUR'],
        ];

        $marcas   = array_keys($marcasModelos);
        $veiculos = [];
        $chassis  = [];

        while (count($veiculos) < 2) {
            $chassi = strtoupper($faker->regexify('[A-Z0-9]{17}'));

            if (in_array($chassi, $chassis)) {
                continue;
            }

            $chassis[] = $chassi;
            $marca     = $faker->randomElement($marcas);
            $modelo    = $faker->randomElement($marcasModelos[$marca]);

            $veiculos[] = [
                'CHASSIS'               => $chassi,
                'CODCLIENTE'            => $faker->numberBetween(1000, 9999),
                'placa'                 => strtoupper($faker->bothify('???-####')),
                'marca'                 => $marca,
                'modelo'                => $modelo,
                'seguradora'            => $faker->randomElement($seguradoras),
                'a1'                    => '0',
                'a3'                    => '0',
                'dt_fechamento'         => null,
                'disp_principal'        => strtoupper($faker->bothify('TK-######')),
                'contrato'              => $faker->numerify('CONT-#####'),
                'data_instalacao'       => null,
                'dt_instalacao'         => null,
                'dt_ultima_atualizacao' => now(),
            ];
        }

        Veiculo::insert($veiculos);
    }
}
