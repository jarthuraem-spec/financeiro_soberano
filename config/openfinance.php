<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Open Finance Brasil — Configuração
    |--------------------------------------------------------------------------
    |
    | Para produção, obtenha as credenciais no Diretório Open Finance Brasil:
    | https://web.directory.openbankingbrasil.org.br
    |
    | Ambiente sandbox: não requer certificado nem client_id.
    | Ambiente produção: requer todos os campos abaixo.
    */

    // ID do cliente registrado no Diretório Open Finance Brasil
    'client_id' => env('OPENFINANCE_CLIENT_ID', ''),

    // URL de callback após autorização OAuth (deve ser registrada no Diretório)
    'redirect_uri' => env('OPENFINANCE_REDIRECT_URI', env('APP_URL') . '/openfinance/callback'),

    // Certificado de transporte ICP-Brasil para mTLS (caminho absoluto ao arquivo .crt/.pem)
    'certificado_path' => env('OPENFINANCE_CERT_PATH', ''),

    // Chave privada do certificado de transporte (caminho absoluto ao .key/.pem)
    'certificado_key_path' => env('OPENFINANCE_CERT_KEY_PATH', ''),

    // Certificado de assinatura para request objects JAR (FAPI 1.0 Advanced)
    'signing_cert_path' => env('OPENFINANCE_SIGNING_CERT_PATH', ''),
    'signing_key_path'  => env('OPENFINANCE_SIGNING_KEY_PATH', ''),
];
