<?php

namespace App\Console\Commands;
use App\Services\ServicoDespachoWebhook;
use Illuminate\Console\Command;

class ProcessarWebhooksOrdensBaixadas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'webhooks:processar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Processa OS baixadas e dispara webhooks para as seguradoras';


    /**
     * Execute the console command.
     */
    public function handle(ServicoDespachoWebhook $servico)
    {
         $this->info('Iniciando processamento de OS baixadas...');

          $servico->dispatch();

          $this->info('Concluído.');
    }
}
