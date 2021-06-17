<?php

return [
    // Key to encrypt model attributes at rest. Must use the same key when decrypt them
    // inside other projects.
    'local_key' => base64_decode(env('LOCAL_KEY')),

    // Public key to encrypt inspection information 'on the way back' from harrie-5
    'inspections_public_key' => env('INSPECTIONS_PUBLIC_KEY'),

    // Public key to encrypt audit information 'on the way back' from harrie-5
    'audit_trail_public_key' => base64_decode(env('AUDIT_TRAIL_PUBLIC_KEY')),
];
