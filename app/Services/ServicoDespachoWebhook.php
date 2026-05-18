<?php

namespace App\Services;

use App\Jobs\EnviarWebhookSeguradoraJob;
use App\Models\Cia;
use App\Models\Os;
use App\Models\Solicitacao;
use App\Models\WebhookEvent;
use Illuminate\Support\Facades\Log;

class ServicoDespachoWebhook
{
    public function dispatch(): void
    {
        $solicitacoes = Solicitacao::query()
            ->where('baixa', 'S')
            ->where('SOLICITADO', '!=', 'C')
            ->whereNotNull('DT_FECHAMENTO')
            ->with('veiculo')
            ->get();

        Log::info("[Despacho] Encontradas {$solicitacoes->count()} solicitações baixadas.");

        foreach ($solicitacoes as $solicitacao) {
            $this->processar($solicitacao);
        }
    }

    private function processar(Solicitacao $solicitacao): void
    {
        $os = Os::where('chassis', $solicitacao->chassis)
            ->where('BAIXA', 'S')
            ->first();

        if (! $os) {
            Log::debug("[Despacho] Nenhuma OS baixada para chassis {$solicitacao->chassis}.");
            return;
        }

        $veiculo = $solicitacao->veiculo;

        if (! $veiculo || ! $veiculo->seguradora) {
            Log::debug("[Despacho] Veículo ou seguradora não encontrada para chassis {$solicitacao->chassis}.");
            return;
        }

        $cia = Cia::where('empresa', $veiculo->seguradora)
            ->where('ativo', 'S')
            ->first();

        if (! $cia || ! $cia->url) {
            Log::debug("[Despacho] Seguradora '{$veiculo->seguradora}' não cadastrada ou sem URL configurada.");
            return;
        }

        $payload = [
            'numero_os'  => $os->NUMERO,
            'chassis'    => $solicitacao->chassis,
            'placa'      => $solicitacao->PLACA,
            'apolice'    => $solicitacao->apolice,
            'nomecli'    => $os->NOMECLI,
            'situacao'   => $os->SITUACAO,
            'data_baixa' => $solicitacao->DT_FECHAMENTO,
            'seguradora' => $veiculo->seguradora,
        ];

        $event = WebhookEvent::firstOrCreate(
            [
                'insurer_code' => $cia->codigo,
                'order_id'     => $os->NUMERO,
                'event_type'   => 'installation_complete',
            ],
            [
                'status'  => 'pending',
                'chassis' => $solicitacao->chassis,
                'apolice' => $solicitacao->apolice,
                'payload' => $payload,
            ]
        );

        if ($event->wasRecentlyCreated) {
            EnviarWebhookSeguradoraJob::dispatch($event);
            Log::info("[Despacho] Job disparado para OS {$os->NUMERO} → {$cia->empresa}.");
        }
    }
}
