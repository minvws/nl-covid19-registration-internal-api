<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\UserNotification;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory;
use SodiumException;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesApplication;

/**
 * Class UserNotificationTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserNotificationTest extends TestCase
{
    use CreatesApplication;
    use RefreshDatabase;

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
     * Notification data stored correctly, without optional fields.
     */
    public function testPostNotification(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $anHourAgo = Carbon::now()->subHour();
        $anHourAgo->microsecond = 0;
        $response = $this->withoutMiddleware()->postJson('/notifications', [
            'datetime' => $anHourAgo->toIso8601String(),
            'registrant' => $user->email,
            'message' => 'This is a test message!',
        ]);
        $response->assertStatus(200);
        $this->assertEquals(
            '{"success":true}',
            $response->getContent()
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
     * Notification data stored correctly, with optional fields.
     */
    public function testPostNotificationWithOptional(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $anHourAgo = Carbon::now()->subHour();
        $anHourAgo->microsecond = 0;
        $response = $this->withoutMiddleware()->postJson('/notifications', [
            'datetime' => $anHourAgo->toIso8601String(),
            'registrant' => $user->email,
            'message' => 'This is a test message!',
            'source' => 'test',
            'source_row' => '1337',
            'source_filename' => 'test filename',
            'source_submitted_at' => $anHourAgo->toIso8601String(),
        ]);
        $response->assertStatus(200);
        $this->assertEquals(
            '{"success":true}',
            $response->getContent()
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
        $this->assertEquals(
            'test',
            $user->userNotifications->first()->source
        );
        $this->assertEquals(
            '1337',
            $user->userNotifications->first()->source_row
        );
        $this->assertEquals(
            'test filename',
            $user->userNotifications->first()->source_filename
        );
        $this->assertEquals(
            $anHourAgo,
            $user->userNotifications->first()->source_submitted_at,
        );
    }


    /**
     * Notification validation.
     */
    public function testPostNotificationNoContent(): void
    {
        $response = $this->withoutMiddleware()->postJson('/notifications');
        $response->assertStatus(422);
        $this->assertEquals(
            '{"datetime":["Datetime is verplicht."],"registrant":["Registrant is verplicht."],' .
            '"message":["Bericht is verplicht."]}',
            $response->getContent()
        );
    }

    /**
     * Notification validation.
     */
    public function testPostNotificationWrongDateFormat(): void
    {
        $user = User::factory()->create();
        $anHourAgo = Carbon::now()->subHour();
        $response = $this->withoutMiddleware()->postjson('/notifications', [
            'datetime' => $anHourAgo->toISOString(),
            'registrant' => $user->email,
            'message' => 'This is a test message!',
        ]);
        $response->assertStatus(422);
        $this->assertEquals(
            '{"datetime":["Datetime moet een geldig datum formaat bevatten."]}',
            $response->getContent()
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
        $response = $this->withoutMiddleware()->postJson('/notifications', [
            'datetime' => $anHourAgo->toIso8601String(),
            'registrant' => $faker->unique()->email,
            'message' => 'This is a test message!',
        ]);
        $response->assertStatus(422);
        $this->assertEquals(
            '{"registrant":["Registrant bestaat niet."]}',
            $response->getContent()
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
        $this->withoutMiddleware()->postJson('/notifications', [
            'datetime' => $anHourAgo->toIso8601String(),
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
