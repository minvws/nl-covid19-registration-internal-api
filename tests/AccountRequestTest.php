<?php

namespace Tests;

use App\Models\AccountRequest;
use Carbon\Carbon;
use Faker\Factory;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class AccountRequestTest
 *
 * @author brouwer@annejan.com
 */
class AccountRequestTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;

    /**
     * A simple get.
     *
     * @return void
     */
    public function testAccountRequestNotExisting()
    {
        $faker = Factory::create();
        $this->withoutMiddleware()->get('/account_request/' . $faker->uuid);
        $this->response->assertStatus(404);
    }

//    /**
//     * A simple get.
//     *
//     * @return void
//     */
//    public function testAccountRequestNotValidUUID()
//    {
//        $this->expectException(Illuminate\Database\QueryException::class);
//        $faker = Faker\Factory::create();
//        $this->withoutMiddleware()->get('/account_request/'. $faker->uuid . '1');
//        $this->response->assertStatus(500);
//    }

    /**
     * A simple get.
     *
     * @return void
     */
    public function testRandomAccountRequestNotExisting()
    {
        $this->withoutMiddleware()->get('/random/account_request/');
        $this->response->assertStatus(404);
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
        $this->withoutMiddleware()->get('/account_request/' . $accountRequest->id);
        $data = json_decode($this->response->getContent());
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
        $this->withoutMiddleware()->get('/random/account_request');
        $data = json_decode($this->response->getContent());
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
        $this->withoutMiddleware()->get('/account_request/' . $accountRequest->id);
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
        $this->withoutMiddleware()->post('/account_request/mark/' . $accountRequest->id);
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
        $this->withoutMiddleware()->post('/account_request/mark/' . $faker->uuid);
        $this->response->assertStatus(404);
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
        $this->withoutMiddleware()->post('/account_request/mark/' . ($accountRequest->id));
        $this->response->assertStatus(409);
    }
}
