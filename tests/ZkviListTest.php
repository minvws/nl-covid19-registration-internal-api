<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Dossier;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class ZkviListTest
 *
 * @author rick@rl-webdiensten.nl
 */
class ZkviListTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;


    /**
     * Test dossiers list not found.
     *
     * @return void
     */
    public function testDossiersListNotFound()
    {
        $this->withoutMiddleware()->get('/dossiers/bsn/');
        $this->response->assertStatus(404);
    }

    /**
     * Test dossiers list empty.
     *
     * @return void
     */
    public function testDossiersListEmpty()
    {
        $fakeBsn = $this->generateFakeExternalBsn("999990007", "Voornaam", "Achternaam", "19700501");

        $this->withoutMiddleware()->get('/dossiers/bsn/' . $fakeBsn);
        $this->response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $this->response->getContent()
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

        $this->withoutMiddleware()->get('/dossiers/bsn/' . $fakeBsn);
        $this->response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $this->response->getContent()
        );
        $this->assertSame(0, Dossier::count());

        $dossier = Dossier::factory()->create(['bsn_external' => $fakeBsn]);
        $this->assertSame(1, Dossier::count());

        $this->withoutMiddleware()->get('/dossiers/bsn/' . $fakeBsn);
        $this->response->assertStatus(200);
        $this->assertEquals(
            json_encode([$dossier->dossier_id]),
            $this->response->getContent()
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
