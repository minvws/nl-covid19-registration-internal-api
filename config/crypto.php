<?php

declare(strict_types=1);

return [
    // Key to encrypt model attributes at rest. Must use the same key when decrypt them
    // inside other projects.
    // @phpstan-ignore-next-line
    'database_at_rest_key' => base64_decode(env('DATABASE_AT_REST_KEY')),
];
