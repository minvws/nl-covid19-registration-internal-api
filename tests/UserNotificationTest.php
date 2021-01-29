<?php

namespace Tests;

use App\Models\UserNotification;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory;
use Illuminate\Support\Facades\Crypt;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class UserNotificationTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserNotificationTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;

    /**
     * Assert the UserNotification is targeted at a User.
     */
    public function testUserNotificationUserRelationship(): void
    {
        $user = User::factory()->create();
        $notification = UserNotification::factory()->create([
            'user_id' => $user->id,
        ]);
        $this->assertInstanceOf(User::class, $notification->user);
        $this->assertEquals($user->id, $notification->user->id);
    }

    /**
     * Notification data stored correctly.
     */
    public function testPostNotification(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $anHourAgo = Carbon::now()->subHour();
        $anHourAgo->microsecond = 0;
        $this->withoutMiddleware()->post('/notification', [
            'datetime' => $anHourAgo->format('Y-m-d\TH:i:s.uP'),
            'registrant' => $user->email,
            'message' => 'This is a test message!',
        ]);
        $this->response->assertStatus(200);
        $this->assertEquals(
            '{"success":true}',
            $this->response->getContent()
        );
        $user = User::find($user->id);
        $this->assertNotEmpty($user->userNotifications);
        $this->assertEquals(
            'This is a test message!',
            $user->userNotifications->first()->message
        );
        $this->assertEquals(
            $anHourAgo,
            $user->userNotifications->first()->registered_at,
        );
    }


    /**
     * Notification validation.
     */
    public function testPostNotificationNoContent(): void
    {
        $this->withoutMiddleware()->post('/notification');
        $this->response->assertStatus(422);
        $this->assertEquals(
            '{"datetime":["Datetime is verplicht."],"registrant":["Registrant is verplicht."],' .
            '"message":["Bericht is verplicht."]}',
            $this->response->getContent()
        );
    }

    /**
     * Notification validation.
     */
    public function testPostNotificationWrongDateFormat(): void
    {
        $user = User::factory()->create();
        $anHourAgo = Carbon::now()->subHour();
        $this->withoutMiddleware()->post('/notification', [
            'datetime' => $anHourAgo->toISOString(),
            'registrant' => $user->email,
            'message' => 'This is a test message!',
        ]);
        $this->response->assertStatus(422);
        $this->assertEquals(
            '{"datetime":["Datetime moet een geldig datum formaat bevatten."]}',
            $this->response->getContent()
        );
    }

    /**
     * Notification validation.
     */
    public function testPostNotificationWrongEmail(): void
    {
        $faker = Factory::create();
        User::factory()->create();
        $anHourAgo = Carbon::now()->subHour();
        $this->withoutMiddleware()->post('/notification', [
            'datetime' => $anHourAgo->format('Y-m-d\TH:i:s.uP'),
            'registrant' => $faker->unique()->email,
            'message' => 'This is a test message!',
        ]);
        $this->response->assertStatus(422);
        $this->assertEquals(
            '{"registrant":["Registrant bestaat niet."]}',
            $this->response->getContent()
        );
    }

    /**
     * Notification data stored correctly.
     * @throws SodiumException
     */
    public function testPostNotificationMessageEncrypted(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $anHourAgo = Carbon::now()->subHour();
        $anHourAgo->microsecond = 0;
        $this->withoutMiddleware()->post('/notification', [
            'datetime' => $anHourAgo->format('Y-m-d\TH:i:s.uP'),
            'registrant' => $user->email,
            'message' => 'This is a test message!',
        ]);
        /** @var UserNotification $notification */
        $notification = UserNotification::get()->last();
        $this->assertEquals('This is a test message!', $notification->message);
        $this->assertNotEquals('This is a test message!', $notification->getOriginal('message'));
        $this->assertEquals('This is a test message!', $this->decrypt($notification->getOriginal('message')));
    }
}
