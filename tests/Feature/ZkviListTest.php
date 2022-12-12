<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Dossier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesApplication;
use Tests\TestCase;

/**
 * Class ZkviListTest
 *
 * @author rick@rl-webdiensten.nl
 */
class ZkviListTest extends TestCase
{
    use CreatesApplication;
    use RefreshDatabase;


    /**
     * Test dossiers list not found.
     *
     * @return void
     */
    public function testDossiersListNotFound()
    {
        $response = $this->withoutMiddleware()->get('/dossiers/bsn/');
        $response->assertStatus(404);
    }

    /**
     * Test dossiers list empty.
     *
     * @return void
     */
    public function testDossiersListEmpty()
    {
        $fakeBsn = $this->generateFakeExternalBsn("999990007", "Voornaam", "Achternaam", "19700501");

        $response = $this->withoutMiddleware()->get('/dossiers/bsn/' . $fakeBsn);
        $response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $response->getContent()
        );
    }

    /**
     * Test dossiers list.
     *
     * @return void
     */
    public function testDossiersLis()
    {
        $fakeBsn = $this->generateFakeExternalBsn("999990007", "Voornaam", "Achternaam", "19700501");

        $response = $this->withoutMiddleware()->get('/dossiers/bsn/' . $fakeBsn);
        $response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $response->getContent()
        );
        $this->assertSame(0, Dossier::count());

        $dossier = Dossier::factory()->create(['bsn_external' => $fakeBsn]);
        $this->assertSame(1, Dossier::count());

        $response = $this->withoutMiddleware()->get('/dossiers/bsn/' . $fakeBsn);
        $response->assertStatus(200);
        $this->assertEquals(
            json_encode([$dossier->dossier_id]),
            $response->getContent()
        );
    }

    private function generateFakeExternalBsn(
        string $bsn,
        string $firstName,
        string $lastName,
        string $birthDate
    ): string|false {
        return hash_hmac(
            "sha256",
            $bsn . "-" . $firstName . "-" . $lastName . "-" . substr($birthDate, 8),
            "KEY"
        );
    }
}
