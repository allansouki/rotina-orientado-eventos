<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CiasSeeder extends Seeder
{
    public function run(): void
    {
        $cias = [
            // ─── A ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Allianz Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api-parceiros.allianz.com.br/v1/webhooks/rastreador',
                'key_api'          => 'sk_allianz_a1b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6',
            ],
            [
                'empresa'          => 'AXA Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 25,
                'ativo'            => 'S',
                'url'              => 'https://integracoes.axa.com.br/webhook/instalacao',
                'key_api'          => 'sk_axa_b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7',
            ],
            [
                'empresa'          => 'Azul Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 15,
                'ativo'            => 'S',
                'url'              => 'https://api.azulseguros.com.br/notificacoes/rastreador',
                'key_api'          => 'sk_azul_c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7f8',
            ],

            // ─── B ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'BB Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.bbseguros.com.br/v2/webhook/os',
                'key_api'          => 'sk_bbs_d4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9',
            ],
            [
                'empresa'          => 'Berkley Seguros do Brasil',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api.berkley.com.br/webhooks/tracker-install',
                'key_api'          => 'sk_berk_e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0',
            ],
            [
                'empresa'          => 'Bradesco Auto/RE',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://parceiros.bradescoseguros.com.br/api/rastreador/evento',
                'key_api'          => 'sk_brad_f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1',
            ],
            [
                'empresa'          => 'Bradesco Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://parceiros.bradescoseguros.com.br/api/rastreador/evento',
                'key_api'          => 'sk_bseg_a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2',
            ],

            // ─── C ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Caixa Seguradora',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.caixaseguradora.com.br/webhook/instalacao',
                'key_api'          => 'sk_cxseg_b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2e3',
            ],
            [
                'empresa'          => 'Chubb Seguros do Brasil',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api-br.chubb.com/v1/rastreador/notificar',
                'key_api'          => 'sk_chub_c9d0e1f2a3b4c5d6e7f8a9b0c1d2e3f4',
            ],
            [
                'empresa'          => 'CNP Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 25,
                'ativo'            => 'S',
                'url'              => 'https://api.cnpseguros.com.br/webhooks/os-concluida',
                'key_api'          => 'sk_cnp_d0e1f2a3b4c5d6e7f8a9b0c1d2e3f4a5',
            ],

            // ─── F ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Fator Seguradora',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api.fatorseguradora.com.br/v1/webhook/rastreador',
                'key_api'          => 'sk_fator_e1f2a3b4c5d6e7f8a9b0c1d2e3f4a5b6',
            ],

            // ─── G ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Generali Brasil Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.generali.com.br/parceiros/webhook/instalacao',
                'key_api'          => 'sk_gen_f2a3b4c5d6e7f8a9b0c1d2e3f4a5b6c7',
            ],

            // ─── H ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'HDI Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.hdiseguros.com.br/v1/notificacoes/rastreador',
                'key_api'          => 'sk_hdi_a3b4c5d6e7f8a9b0c1d2e3f4a5b6c7d8',
            ],

            // ─── I ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Itaú Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 15,
                'ativo'            => 'S',
                'url'              => 'https://api.itauseguros.com.br/webhooks/os',
                'key_api'          => 'sk_itau_b4c5d6e7f8a9b0c1d2e3f4a5b6c7d8e9',
            ],

            // ─── L ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Liberty Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 25,
                'ativo'            => 'S',
                'url'              => 'https://parceiros.libertyseguros.com.br/api/webhook/instalacao',
                'key_api'          => 'sk_lib_c5d6e7f8a9b0c1d2e3f4a5b6c7d8e9f0',
            ],

            // ─── M ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Mapfre Seguradora',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.mapfre.com.br/v2/rastreador/webhook',
                'key_api'          => 'sk_mapfre_d6e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1',
            ],
            [
                'empresa'          => 'Marítima Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api.maritima.com.br/webhook/os-instalacao',
                'key_api'          => 'sk_mar_e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2',
            ],
            [
                'empresa'          => 'Mitsui Sumitomo Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 25,
                'ativo'            => 'S',
                'url'              => 'https://api.mitsui-sumitomo.com.br/v1/webhook/rastreador',
                'key_api'          => 'sk_mits_f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3',
            ],

            // ─── N ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Nobre Seguradora',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'N', // inativa
                'url'              => null,
                'key_api'          => null,
            ],

            // ─── P ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Porto Seguro',
                'dias_off'         => 0,
                'dias_data_limite'  => 15,
                'ativo'            => 'S',
                'url'              => 'https://api.portoseguro.com.br/v3/webhook/rastreador',
                'key_api'          => 'sk_porto_a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4',
            ],
            [
                'empresa'          => 'Pottencial Seguradora',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api.pottencial.com.br/webhooks/instalacao',
                'key_api'          => 'sk_pott_b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5',
            ],

            // ─── Q ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'QBE Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api-br.qbe.com/v1/webhook/tracker',
                'key_api'          => 'sk_qbe_c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5f6',
            ],

            // ─── S ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Sancor Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 25,
                'ativo'            => 'S',
                'url'              => 'https://api.sancorseguros.com.br/webhook/os',
                'key_api'          => 'sk_sanc_d2e3f4a5b6c7d8e9f0a1b2c3d4e5f6a7',
            ],
            [
                'empresa'          => 'Santander Auto Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.santanderseguros.com.br/v1/webhook/rastreador',
                'key_api'          => 'sk_sant_e3f4a5b6c7d8e9f0a1b2c3d4e5f6a7b8',
            ],
            [
                'empresa'          => 'Sompo Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.somposeguros.com.br/webhook/instalacao',
                'key_api'          => 'sk_somp_f4a5b6c7d8e9f0a1b2c3d4e5f6a7b8c9',
            ],
            [
                'empresa'          => 'SulAmérica Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.sulamerica.com.br/v2/webhook/rastreador',
                'key_api'          => 'sk_sula_a5b6c7d8e9f0a1b2c3d4e5f6a7b8c9d0',
            ],
            [
                'empresa'          => 'Sura Seguros do Brasil',
                'dias_off'         => 0,
                'dias_data_limite'  => 25,
                'ativo'            => 'S',
                'url'              => 'https://api.suraseguros.com.br/webhooks/os-concluida',
                'key_api'          => 'sk_sura_b6c7d8e9f0a1b2c3d4e5f6a7b8c9d0e1',
            ],

            // ─── T ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Tokio Marine Seguradora',
                'dias_off'         => 0,
                'dias_data_limite'  => 20,
                'ativo'            => 'S',
                'url'              => 'https://api.tokiomarine.com.br/v1/webhook/instalacao',
                'key_api'          => 'sk_toki_c7d8e9f0a1b2c3d4e5f6a7b8c9d0e1f2',
            ],

            // ─── Z ──────────────────────────────────────────────────────────
            [
                'empresa'          => 'Zurich Seguros',
                'dias_off'         => 0,
                'dias_data_limite'  => 30,
                'ativo'            => 'S',
                'url'              => 'https://api-br.zurich.com/v1/parceiros/webhook/rastreador',
                'key_api'          => 'sk_zur_d8e9f0a1b2c3d4e5f6a7b8c9d0e1f2a3',
            ],
        ];

        DB::table('cias')->insert($cias);
    }
}
