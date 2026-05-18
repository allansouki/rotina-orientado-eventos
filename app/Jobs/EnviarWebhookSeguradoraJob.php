<?php

namespace App\Jobs;

use App\Models\WebhookEvent;           // o evento que vamos processar
use App\Services\ServicoEnvioWebhook;  // o serviço que faz o POST HTTP
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;    // para logar erros no failed()
use Throwable;
                      // para capturar qualquer exceção no failed()

class EnviarWebhookSeguradoraJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;

    public function backoff(): array
    {
        return [30, 60, 120];
    }

    /**
     * Create a new job instance.
     */
    public function __construct(public WebhookEvent $event)
    {

    }

    /**
     * Execute the job.
     */
    public function handle(ServicoEnvioWebhook $servico): void
    {
        $this->event->update(['status' => 'processing']);

        $sucesso = $servico->send($this->event);

        if (! $sucesso) {
        throw new \Exception(
            "Webhook falhou para OS {$this->event->order_id}"
        );
    }
    }


    public function failed(Throwable $e): void
{
    $this->event->update(['status' => 'failed']);

    Log::error("[Job] Webhook falhou definitivamente.", [
        'event_id' => $this->event->id,
        'order_id' => $this->event->order_id,
        'erro'     => $e->getMessage(),
    ]);
}

}
