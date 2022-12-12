<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Vaccination;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesApplication;
use Tests\TestCase;

/**
 * Class VaccinationListsTest
 *
 * @author brouwer@annejan.com
 */
class VaccinationListsTest extends TestCase
{
    use CreatesApplication;
    use RefreshDatabase;

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testVaccinationsListingEmpty()
    {
        $response = $this->withoutMiddleware()->get('/vaccinations/unsynchronised');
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
        Vaccination::factory()->create();
        $response = $this->withoutMiddleware()->get('/vaccinations/unsynchronised');
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::first();
        $this->assertEquals(
            '["' . $vaccination->id . '"]',
            $response->getContent()
        );
    }

    /**
     * A listing without content.
     *
     * @return void
     */
    public function testVaccinationsListingAfterSync()
    {
        Vaccination::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        $response = $this->withoutMiddleware()->get('/vaccinations/unsynchronised');
        $this->assertEquals(
            "[]",
            $response->getContent()
        );
    }

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testVaccinationsSynchronisedListing()
    {
        $response = $this->withoutMiddleware()->get('/vaccinations/synchronised');
        $response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $response->getContent()
        );
    }

    /**
     * A listing without content.
     *
     * @return void
     */
    public function testVaccinationsSynchronisedListingEmpty()
    {
        Vaccination::factory()->create();
        $response = $this->withoutMiddleware()->get('/vaccinations/synchronised');
        $this->assertEquals(
            "[]",
            $response->getContent()
        );
    }

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testVaccinationsSynchronisedListingAfterSync()
    {
        Vaccination::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        /** @var Vaccination $vaccination */
        $vaccination = Vaccination::first();
        $response = $this->withoutMiddleware()->get('/vaccinations/synchronised');
        $this->assertEquals(
            '["' . $vaccination->id . '"]',
            $response->getContent()
        );
    }

    /**
     * A listing with content.
     *
     * @return void
     */
    public function testVaccinationsCount()
    {
        $response = $this->withoutMiddleware()->get('/vaccinations/count/unsynchronised');
        $this->assertEquals(0, $response->getContent());
        Vaccination::factory()->create();
        $response = $this->withoutMiddleware()->get('/vaccinations/count/unsynchronised');
        $this->assertEquals(1, $response->getContent());
        $response = $this->withoutMiddleware()->get('/vaccinations/count/synchronised');
        $this->assertEquals(0, $response->getContent());
    }

    /**
     * A count with content.
     *
     * @return void
     */
    public function testVaccinationsSynchronisedCount()
    {
        $response = $this->withoutMiddleware()->get('/vaccinations/count/synchronised');
        $this->assertEquals(0, $response->getContent());
        Vaccination::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        $response = $this->withoutMiddleware()->get('/vaccinations/count/synchronised');
        $this->assertEquals(1, $response->getContent());
        $response = $this->withoutMiddleware()->get('/vaccinations/count/unsynchronised');
        $this->assertEquals(0, $response->getContent());
    }
}
