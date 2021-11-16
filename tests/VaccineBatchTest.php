<?php

namespace Tests;

use App\Models\Vaccination;
use App\Models\VaccineBatch;
use Carbon\Carbon;
use Faker\Factory;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class VaccineBatchTest
 *
 * @author jthijssen@noxlogic.nl
 */
class VaccineBatchTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testBatchListingEmpty()
    {
        $this->withoutMiddleware()->get('/vaccine-batches');
        $this->response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $this->response->getContent()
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
        $this->withoutMiddleware()->get('/vaccine-batches');
        /** @var VaccineBatch $vacination */
        $batch = VaccineBatch::first();

        $retrievedItems = json_decode($this->response->getContent(), true);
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

        $this->withoutMiddleware()->post('/vaccine-batches', [
            'hpk_code' => $batch->hpk_code,
        ]);
        $this->response->assertStatus(422);

        $this->withoutMiddleware()->post('/vaccine-batches', [
            'hpk_code' => $batch->hpk_code,
            'lot_number' => (string)$batch->lot_number,
            'product_name' => $batch->product_name,
            'entry_date' => $batch->entry_date->toIso8601String(),
            'expiration_date' => $batch->expiration_date->toIso8601String(),
        ]);
        $this->response->assertStatus(200);

        $backreadBatch = VaccineBatch::latest()->first();
        $this->assertEquals($backreadBatch->hpk_code, $batch->hpk_code);
    }
}
