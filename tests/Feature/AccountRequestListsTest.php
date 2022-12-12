<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AccountRequest;
use Carbon\Carbon;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesApplication;

/**
 * Class AccountRequestListsTest
 *
 * @author brouwer@annejan.com
 */
class AccountRequestListsTest extends TestCase
{
    use CreatesApplication;
    use RefreshDatabase;

    /**
     * A listing with content.
     *
     * @return void
     */
    public function testAccountRequestsCount()
    {
        $response = $this->withoutMiddleware()->get('/account_requests/count/unsynchronised');
        $this->assertEquals(0, $response->getContent());
        AccountRequest::factory()->create();
        $response = $this->withoutMiddleware()->get('/account_requests/count/unsynchronised');
        $this->assertEquals(1, $response->getContent());
        $response = $this->withoutMiddleware()->get('/account_requests/count/synchronised');
        $this->assertEquals(0, $response->getContent());
    }

    /**
     * A count with content.
     *
     * @return void
     */
    public function testAccountRequestsSynchronisedCount()
    {
        $response = $this->withoutMiddleware()->get('/account_requests/count/synchronised');
        $this->assertEquals(0, $response->getContent());
        AccountRequest::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        $response = $this->withoutMiddleware()->get('/account_requests/count/synchronised');
        $this->assertEquals(1, $response->getContent());
        $response = $this->withoutMiddleware()->get('/account_requests/count/unsynchronised');
        $this->assertEquals(0, $response->getContent());
    }
}
