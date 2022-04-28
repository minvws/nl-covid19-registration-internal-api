<?php

declare(strict_types=1);

namespace Tests;

use Laravel\Lumen\Application;
use Laravel\Lumen\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Creates the application.
     *
     * @return Application
     */
    public function createApplication()
    {
        return require __DIR__ . '/../bootstrap/app.php';
    }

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
            config('crypto.local_key')
        );
        sodium_memzero($value);
        return $plain;
    }
}
