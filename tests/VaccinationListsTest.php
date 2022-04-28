<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Vaccination;
use Carbon\Carbon;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class VaccinationListsTest
 *
 * @author brouwer@annejan.com
 */
class VaccinationListsTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testVaccinationsListingEmpty()
    {
        $this->withoutMiddleware()->get('/vaccinations/unsynchronised');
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
        Vaccination::factory()->create();
        $this->withoutMiddleware()->get('/vaccinations/unsynchronised');
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::first();
        $this->assertEquals(
            '["' . $vaccination->id . '"]',
            $this->response->getContent()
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
        $this->withoutMiddleware()->get('/vaccinations/unsynchronised');
        $this->assertEquals(
            "[]",
            $this->response->getContent()
        );
    }

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testVaccinationsSynchronisedListing()
    {
        $this->withoutMiddleware()->get('/vaccinations/synchronised');
        $this->response->assertStatus(200);
        $this->assertEquals(
            "[]",
            $this->response->getContent()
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
        $this->withoutMiddleware()->get('/vaccinations/synchronised');
        $this->assertEquals(
            "[]",
            $this->response->getContent()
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
        $this->withoutMiddleware()->get('/vaccinations/synchronised');
        $this->assertEquals(
            '["' . $vaccination->id . '"]',
            $this->response->getContent()
        );
    }

    /**
     * A listing with content.
     *
     * @return void
     */
    public function testVaccinationsCount()
    {
        $this->withoutMiddleware()->get('/vaccinations/count/unsynchronised');
        $this->assertEquals(0, $this->response->getContent());
        Vaccination::factory()->create();
        $this->withoutMiddleware()->get('/vaccinations/count/unsynchronised');
        $this->assertEquals(1, $this->response->getContent());
        $this->withoutMiddleware()->get('/vaccinations/count/synchronised');
        $this->assertEquals(0, $this->response->getContent());
    }

    /**
     * A count with content.
     *
     * @return void
     */
    public function testVaccinationsSynchronisedCount()
    {
        $this->withoutMiddleware()->get('/vaccinations/count/synchronised');
        $this->assertEquals(0, $this->response->getContent());
        Vaccination::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        $this->withoutMiddleware()->get('/vaccinations/count/synchronised');
        $this->assertEquals(1, $this->response->getContent());
        $this->withoutMiddleware()->get('/vaccinations/count/unsynchronised');
        $this->assertEquals(0, $this->response->getContent());
    }
}
