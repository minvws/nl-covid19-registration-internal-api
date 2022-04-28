<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Vaccination;
use Carbon\Carbon;
use Faker\Factory;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class VaccinationTest
 *
 * @author brouwer@annejan.com
 */
class VaccinationTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;

    /**
     * A simple get.
     *
     * @return void
     */
    public function testVaccinationNotExisting()
    {
        $faker = Factory::create();
        $this->withoutMiddleware()->get('/vaccinations/entry/' . $faker->uuid);
        $this->response->assertStatus(404);
    }

//    /**
//     * A simple get.
//     *
//     * @return void
//     */
//    public function testVaccinationNotValidUUID()
//    {
//        $this->expectException(Illuminate\Database\QueryException::class);
//        $faker = Faker\Factory::create();
//        $this->withoutMiddleware()->get('/vaccination/'. $faker->uuid . '1');
//        $this->response->assertStatus(500);
//    }

    /**
     * A simple get.
     *
     * @return void
     */
    public function testRandomVaccinationNotExisting()
    {
        $this->withoutMiddleware()->get('/vaccinations/random');
        $this->response->assertStatus(404);
    }

    /**
     * Getting a Vaccination with content.
     *
     * @return void
     */
    public function testVaccination()
    {
        Vaccination::factory()->create();
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::firstOrFail();
        $this->withoutMiddleware()->get('/vaccinations/entry/' . $vaccination->id);
        $data = json_decode($this->response->getContent());
        $this->assertEquals($vaccination->id, $data->id);
        $this->assertEquals($vaccination->registration, $data->registration);
        $this->assertEquals($vaccination->keyid_server, $data->keyid_server);
        $this->assertEquals($vaccination->keyid_client, $data->keyid_client);
        $this->assertNull($data->synchronised_at);
        $this->assertFalse($data->synchronised);
    }

    /**
     * Getting a Vaccination with content.
     *
     * @return void
     */
    public function testRandomVaccination()
    {
        Vaccination::factory()->create();
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::firstOrFail();
        $this->withoutMiddleware()->get('/vaccinations/random');
        $data = json_decode($this->response->getContent());
        $this->assertEquals($vaccination->id, $data->id);
        $this->assertEquals($vaccination->registration, $data->registration);
        $this->assertEquals($vaccination->keyid_server, $data->keyid_server);
        $this->assertEquals($vaccination->keyid_client, $data->keyid_client);
        $this->assertNull($data->synchronised_at);
        $this->assertFalse($data->synchronised);
    }

    /**
     * Getting a Vaccination does not sets it synchronised_at time.
     *
     * @return void
     */
    public function testGettingVaccinationDoesNotSetsSynchronisedAt()
    {
        Vaccination::factory()->create();
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::firstOrFail();
        $this->assertNull($vaccination->synchronised_at);
        $this->withoutMiddleware()->get('/vaccinations/entry/' . $vaccination->id);
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $this->assertNull($vaccination->synchronised_at);
        $this->assertFalse($vaccination->synchronised);
    }

    /**
     * Marking a vaccination sets it's synchronised_at date-time.
     *
     * @return void
     */
    public function testMarkingVaccinationsSetsSynchronisedAt()
    {
        Vaccination::factory()->create();
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::firstOrFail();
        $this->assertNull($vaccination->synchronised_at);
        $this->withoutMiddleware()->post('/vaccinations/entry/' . $vaccination->id . '/mark');
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $this->assertTrue($vaccination->synchronised);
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
        $faker = Factory::create();
        $this->withoutMiddleware()->post('/vaccinations/entry/' . $faker->uuid . '/mark');
        $this->response->assertStatus(404);
    }

    /**
     * Another simple post.
     *
     * @return void
     */
    public function testMarkVaccinationAlreadySynchronised()
    {
        Vaccination::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::firstOrFail();
        $this->withoutMiddleware()->post('/vaccinations/entry/' . ($vaccination->id) . '/mark');
        $this->response->assertStatus(409);
    }
}
