<?php

declare(strict_types=1);

namespace Tests;

use App\Models\AccountRequest;
use Carbon\Carbon;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class AccountRequestListsTest
 *
 * @author brouwer@annejan.com
 */
class AccountRequestListsTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;

    /**
     * A listing with content.
     *
     * @return void
     */
    public function testAccountRequestsCount()
    {
        $this->withoutMiddleware()->get('/account_requests/count/unsynchronised');
        $this->assertEquals(0, $this->response->getContent());
        AccountRequest::factory()->create();
        $this->withoutMiddleware()->get('/account_requests/count/unsynchronised');
        $this->assertEquals(1, $this->response->getContent());
        $this->withoutMiddleware()->get('/account_requests/count/synchronised');
        $this->assertEquals(0, $this->response->getContent());
    }

    /**
     * A count with content.
     *
     * @return void
     */
    public function testAccountRequestsSynchronisedCount()
    {
        $this->withoutMiddleware()->get('/account_requests/count/synchronised');
        $this->assertEquals(0, $this->response->getContent());
        AccountRequest::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        $this->withoutMiddleware()->get('/account_requests/count/synchronised');
        $this->assertEquals(1, $this->response->getContent());
        $this->withoutMiddleware()->get('/account_requests/count/unsynchronised');
        $this->assertEquals(0, $this->response->getContent());
    }
}
