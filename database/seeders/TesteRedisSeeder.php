<?php

namespace Database\Seeders;

use App\Jobs\EnviarWebhookSeguradoraJob;
use App\Models\Cia;
use App\Models\WebhookEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TesteRedisSeeder extends Seeder
{
    public function run(): void
    {
        $cias    = Cia::where('ativo', 'S')->whereNotNull('url')->get();
        $total   = 5000;
        $eventos = [];
        $agora   = now()->toDateTimeString();

        for ($i = 1; $i <= $total; $i++) {
            $cia      = $cias->random();
            $chassis  = strtoupper(substr(md5($i), 0, 17));

            $eventos[] = [
                'insurer_code'   => $cia->codigo,
                'order_id'       => 90000 + $i,
                'event_type'     => 'installation_complete',
                'status'         => 'pending',
                'chassis'        => $chassis,
                'apolice'        => 'TESTE-' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'payload'        => json_encode([
                    'numero_os'  => 90000 + $i,
                    'chassis'    => $chassis,
                    'placa'      => 'TST' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'apolice'    => 'TESTE-' . str_pad($i, 5, '0', STR_PAD_LEFT),
                    'nomecli'    => 'Cliente Teste ' . $i,
                    'situacao'   => 'Instalação concluída',
                    'data_baixa' => $agora,
                    'seguradora' => $cia->empresa,
                ]),
                'attempts_count' => 0,
                'created_at'     => $agora,
                'updated_at'     => $agora,
            ];
        }

        // insere em lotes de 500
        foreach (array_chunk($eventos, 500) as $lote) {
            DB::table('webhook_events')->insert($lote);
        }

        $this->command->info('5000 eventos inseridos. Disparando jobs...');

        // dispara todos os jobs
        WebhookEvent::where('status', 'pending')
            ->whereIn('order_id', range(90001, 90000 + $total))
            ->each(function (WebhookEvent $event) {
                EnviarWebhookSeguradoraJob::dispatch($event);
            });

        $this->command->info('5000 jobs disparados no Redis!');
    }
}
