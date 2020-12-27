<?php

use App\Models\Vaccination;
use Carbon\Carbon;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class VaccinationTest
 *
 * @author brouwer@annejan.com
 */
class VaccinationTest extends TestCase
{
    use DatabaseMigrations, DatabaseTransactions;

    /**
     * A simple get.
     *
     * @return void
     */
    public function testVaccinationNotExisting()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create();
        $this->withoutMiddleware()->get('/vaccination/'.($vaccination->id + 1));
        $this->response->assertStatus(404);
    }

    /**
     * Getting a Vaccination with content.
     *
     * @return void
     */
    public function testVaccination()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create();
        $this->withoutMiddleware()->get('/vaccination/'.$vaccination->id);
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $data = json_decode($this->response->getContent());
        $this->assertEquals($vaccination->id, $data->id);
        $this->assertEquals($vaccination->registration, $data->registration);
        $this->assertEquals($vaccination->keyid_server, $data->keyid_server);
        $this->assertEquals($vaccination->keyid_client, $data->keyid_client);
        $this->assertNull($data->synchronised_at);
    }

    /**
     * Getting a Vaccination does not sets it synchronised_at time.
     *
     * @return void
     */
    public function testGettingVaccinationDoesNotSetsSynchronisedAt()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create();
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $this->assertNull($vaccination->synchronised_at);
        $this->withoutMiddleware()->get('/vaccination/'.$vaccination->id);
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $this->assertNull($vaccination->synchronised_at);
    }

    /**
     * Marking a vaccination sets it's synchronised_at date-time.
     *
     * @return void
     */
    public function testMarkingVaccinationsSetsSynchronisedAt()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create();
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $this->assertNull($vaccination->synchronised_at);
        $this->withoutMiddleware()->post('/mark/'.$vaccination->id);
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $this->assertNotNull($vaccination->synchronised_at);
        $this->assertEquals(
            $now,
            $vaccination->synchronised_at->format('Y-m-d H:i:s')
        );
    }

    /**
     * A simple post.
     *
     * @return void
     */
    public function testMarkVaccinationNotExisting()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create();
        $this->withoutMiddleware()->post('/mark/'.($vaccination->id + 1));
        $this->response->assertStatus(404);
    }

    /**
     * Another simple post.
     *
     * @return void
     */
    public function testMarkVaccinationAlreadySynchronised()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create([
            'synchronised_at' => Carbon::now()
        ]);
        $this->withoutMiddleware()->post('/mark/'.($vaccination->id));
        $this->response->assertStatus(409);
    }
}
