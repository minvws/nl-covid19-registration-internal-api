<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\VaccineBatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesApplication;
use Tests\TestCase;

/**
 * Class VaccineBatchTest
 *
 * @author jthijssen@noxlogic.nl
 */
class VaccineBatchTest extends TestCase
{
    use CreatesApplication;
    use RefreshDatabase;

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testBatchListingEmpty()
    {
        $response = $this->withoutMiddleware()->get('/vaccine-batches');
        $response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $response->getContent()
        );
    }

    /**
     * A listing with content.
     *
     * @return void
     */
    public function testVaccinationsListing()
    {
        VaccineBatch::factory()->create();
        $response = $this->withoutMiddleware()->get('/vaccine-batches');
        /** @var VaccineBatch $vacination */
        $batch = VaccineBatch::first();

        $retrievedItems = json_decode($response->getContent(), true);
        $this->assertEquals($retrievedItems[0]['hpk_code'], $batch->hpk_code);
        $this->assertEquals($retrievedItems[0]['lot_number'], $batch->lot_number);
        $this->assertEquals($retrievedItems[0]['product_name'], $batch->product_name);
    }


    /**
     * A listing with content.
     *
     * @return void
     */
    public function testAddBatch()
    {
        /** @var VaccineBatch $vacination */
        $batch = VaccineBatch::factory()->create();

        $response = $this->withoutMiddleware()->postJson('/vaccine-batches', [
            'hpk_code' => $batch->hpk_code,
        ]);
        $response->assertStatus(422);

        $response = $this->withoutMiddleware()->postJson('/vaccine-batches', [
            'hpk_code' => $batch->hpk_code,
            'lot_number' => (string)$batch->lot_number,
            'product_name' => $batch->product_name,
            'entry_date' => $batch->entry_date->toIso8601String(),
            'expiration_date' => $batch->expiration_date->toIso8601String(),
        ]);
        $response->assertStatus(200);

        $backreadBatch = VaccineBatch::latest()->first();
        $this->assertEquals($backreadBatch->hpk_code, $batch->hpk_code);
    }
}
