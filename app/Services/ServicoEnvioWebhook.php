<?php

namespace App\Services;

use App\Models\WebhookAttempt;
use App\Models\WebhookEvent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ServicoEnvioWebhook
{
    public function send(WebhookEvent $event): bool
    {
        $cia            = $event->cia;
        $success        = false;
        $responseStatus = null;
        $responseBody   = null;
        $errorMessage   = null;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $cia->key_api,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])
            ->timeout(30)
            ->post($cia->url, $event->payload);

            $success        = $response->successful();
            $responseStatus = $response->status();
            $responseBody   = $response->body();
            $errorMessage   = $success ? null : $response->body();

        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
        }

        WebhookAttempt::create([
            'webhook_event_id' => $event->id,
            'attempt_number'   => $event->attempts_count + 1,
            'request_payload'  => $event->payload,
            'response_status'  => $responseStatus,
            'response_body'    => $responseBody,
            'error_message'    => $errorMessage,
        ]);

        $event->increment('attempts_count');

        if ($success) {
            $event->update(['status' => 'sent']);
            Log::info("[Envio] Webhook enviado com sucesso para OS {$event->order_id}.", [
                'cia'    => $cia->empresa,
                'status' => $responseStatus,
            ]);
        } else {
            Log::warning("[Envio] Falha ao enviar webhook para OS {$event->order_id}.", [
                'cia'          => $cia->empresa,
                'status'       => $responseStatus,
                'error'        => $errorMessage,
            ]);
        }

        return $success;
    }
}
