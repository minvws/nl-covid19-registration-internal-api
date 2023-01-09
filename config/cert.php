<?php

declare(strict_types=1);

return [
    // Users must present a client certificate in order to access the API
    'use_client_certs' => env('USE_CLIENT_CERT', true),

    // Define the different certificates that can be used in the cn: middleware
    'clients' => [
        'zeiko' => env('ZEIKO_CLIENT_DN'),
        'viep' => env('VIEP_CLIENT_DN'),
    ]
];
