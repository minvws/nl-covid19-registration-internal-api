<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AccountRequest;
use Carbon\Carbon;
use Faker\Factory;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesApplication;

/**
 * Class AccountRequestTest
 *
 * @author brouwer@annejan.com
 */
class AccountRequestTest extends TestCase
{
    use CreatesApplication;
    use RefreshDatabase;


    /**
     * A simple get.
     *
     * @return void
     */
    public function testAccountRequestNotExisting()
    {
        $faker = Factory::create();
        $response = $this->withoutMiddleware()->get('/account_requests/entry/' . $faker->uuid);
        $response->assertStatus(404);
    }

    /**
     * A simple get.
     *
     * @return void
     */
    public function testRandomAccountRequestNotExisting()
    {
        $response = $this->withoutMiddleware()->get('/account_requests/random');
        $response->assertStatus(404);
    }

    /**
     * Getting a AccountRequest with content.
     *
     * @return void
     */
    public function testAccountRequest()
    {
        AccountRequest::factory()->create();
        /** @var AccountRequest $vacination */
        $accountRequest = AccountRequest::firstOrFail();
        $response = $this->withoutMiddleware()->get('/account_requests/entry/' . $accountRequest->id);
        $data = json_decode($response->getContent());
        $this->assertEquals($accountRequest->id, $data->id);
        $this->assertEquals($accountRequest->registration, $data->registration);
        $this->assertEquals($accountRequest->keyid_server, $data->keyid_server);
        $this->assertEquals($accountRequest->keyid_client, $data->keyid_client);
        $this->assertNull($data->synchronised_at);
        $this->assertFalse($data->synchronised);
    }

    /**
     * Getting a AccountRequest with content.
     *
     * @return void
     */
    public function testRandomAccountRequest()
    {
        AccountRequest::factory()->create();
        /** @var AccountRequest $vacination */
        $accountRequest = AccountRequest::firstOrFail();
        $response = $this->withoutMiddleware()->get('/account_requests/random');
        $data = json_decode($response->getContent());
        $this->assertEquals($accountRequest->id, $data->id);
        $this->assertEquals($accountRequest->registration, $data->registration);
        $this->assertEquals($accountRequest->keyid_server, $data->keyid_server);
        $this->assertEquals($accountRequest->keyid_client, $data->keyid_client);
        $this->assertNull($data->synchronised_at);
        $this->assertFalse($data->synchronised);
    }

    /**
     * Getting a AccountRequest does not sets it synchronised_at time.
     *
     * @return void
     */
    public function testGettingAccountRequestDoesNotSetsSynchronisedAt()
    {
        AccountRequest::factory()->create();
        /** @var AccountRequest $vacination */
        $accountRequest = AccountRequest::firstOrFail();
        $this->assertNull($accountRequest->synchronised_at);
        $response = $this->withoutMiddleware()->get('/account_requests/entry/' . $accountRequest->id);
        $accountRequest = AccountRequest::findOrFail($accountRequest->id);
        $this->assertNull($accountRequest->synchronised_at);
        $this->assertFalse($accountRequest->synchronised);
    }

    /**
     * Marking a account_request sets it's synchronised_at date-time.
     *
     * @return void
     */
    public function testMarkingAccountRequestsSetsSynchronisedAt()
    {
        AccountRequest::factory()->create();
        /** @var AccountRequest $vacination */
        $accountRequest = AccountRequest::firstOrFail();
        $this->assertNull($accountRequest->synchronised_at);
        $this->withoutMiddleware()->post('/account_requests/entry/' . $accountRequest->id . '/mark');
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $accountRequest = AccountRequest::findOrFail($accountRequest->id);
        $this->assertTrue($accountRequest->synchronised);
        $this->assertNotNull($accountRequest->synchronised_at);
        $this->assertEquals(
            $now,
            $accountRequest->synchronised_at->format('Y-m-d H:i:s')
        );
    }

    /**
     * A simple post.
     *
     * @return void
     */
    public function testMarkAccountRequestNotExisting()
    {
        $faker = Factory::create();
        $response = $this->withoutMiddleware()->post('/account_requests/entry/' . $faker->uuid . '/mark');
        $response->assertStatus(404);
    }

    /**
     * Another simple post.
     *
     * @return void
     */
    public function testMarkAccountRequestAlreadySynchronised()
    {
        AccountRequest::factory()->create([
            'synchronised_at' => Carbon::now(),
            'synchronised' => true,
        ]);
        /** @var AccountRequest $vacination */
        $accountRequest = AccountRequest::firstOrFail();
        $response = $this->withoutMiddleware()->post('/account_requests/entry/' . ($accountRequest->id) . '/mark');
        $response->assertStatus(409);
    }
}
