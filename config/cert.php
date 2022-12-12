<?php

declare(strict_types=1);

return [
    // Users must present a client certificate in order to access the API
    'use_client_certs' => env('USE_CLIENT_CERT', true),

    // Define the different certificates that can be used in the cn: middleware
    'clients' => [
        'h5' => env('H5_CLIENT_DN'),
        'h6' => env('H6_CLIENT_DN'),
        'h13' => env('H13_CLIENT_DN'),
    ]
];
