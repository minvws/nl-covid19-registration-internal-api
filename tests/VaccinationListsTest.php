<?php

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
    use DatabaseMigrations, DatabaseTransactions;

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testVaccinationsListingEmpty()
    {
        $this->withoutMiddleware()->get('/vaccinations');
        $this->response->assertStatus(200);
        $this->assertEquals(
            "[]", $this->response->getContent()
        );
    }

    /**
     * A listing with content.
     *
     * @return void
     */
    public function testVaccinationsListing()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create();
        $this->withoutMiddleware()->get('/vaccinations');
        $this->assertEquals(
            "[" . $vaccination->id . "]", $this->response->getContent()
        );
    }

    /**
     * A listing without content.
     *
     * @return void
     */
    public function testVaccinationsListingAfterSync()
    {
        /** @var Vaccination $vacination */
        $vaccination = Vaccination::factory()->create([
            'synchronised_at' => Carbon::now()
        ]);
        $vaccination->save();
        $this->withoutMiddleware()->get('/vaccinations');
        $this->assertEquals(
            "[]", $this->response->getContent()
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
            "[]", $this->response->getContent()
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
            "[]", $this->response->getContent()
        );
    }

    /**
     * A simple listing.
     *
     * @return void
     */
    public function testVaccinationsSynchronisedListingAfterSync()
    {
        $vaccination = Vaccination::factory()->create([
            'synchronised_at' => Carbon::now()
        ]);
        $vaccination->save();
        $this->withoutMiddleware()->get('/vaccinations/synchronised');
        $this->assertEquals(
            "[".$vaccination->id."]", $this->response->getContent()
        );
    }
}
