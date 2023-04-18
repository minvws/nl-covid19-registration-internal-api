<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use SodiumException;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Decrypt data encrypted by App\Models\Traits\Encrypted
     *
     * @param string $value
     * @return false|string
     * @throws SodiumException
     */
    protected function decrypt(string $value)
    {
        $decoded = json_decode(base64_decode($value));
        $plain = sodium_crypto_secretbox_open(
            sodium_hex2bin($decoded->value),
            sodium_hex2bin($decoded->nonce),
            config('crypto.database_at_rest_key')
        );
        sodium_memzero($value);
        return $plain;
    }
}
