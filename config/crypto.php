<?php

declare(strict_types=1);

return [
    // Key to encrypt model attributes at rest. Must use the same key when decrypt them
    // inside other projects.
    'local_key' => base64_decode(env('LOCAL_KEY')),
];
