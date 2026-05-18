<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CiasSeeder::class,       // 1. seguradoras
            VeiculosSeeder::class,   // 2. veículos (depende de cias)
            OsSeeder::class,         // 3. ordens de serviço (depende de veiculos)
            SolicitacaoSeeder::class, // 4. solicitações (depende de os)
        ]);
    }
}
