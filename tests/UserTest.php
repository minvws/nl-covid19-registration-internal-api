<?php

declare(strict_types=1);

namespace Tests;

use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class UserTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserTest extends TestCase
{
    use DatabaseMigrations;
    use DatabaseTransactions;

    /**
     * Assert the User can have UserNotifications.
     */
    public function testUserUserNotificationsRelationship(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->assertEmpty($user->userNotifications);
        /** @var UserNotification $notification */
        $notification = UserNotification::factory()->create(['user_id' => $user->id]);
        /** @var User $user */
        $user = User::find($user->id);
        $this->assertCount(1, $user->userNotifications);
        $this->assertInstanceOf(Collection::class, $user->userNotifications);
        $this->assertInstanceOf(UserNotification::class, $user->userNotifications->first());
        /** @var UserNotification $userUserNotification */
        $userUserNotification = $user->userNotifications->first();
        $this->assertEquals($notification->id, $userUserNotification->id);
        UserNotification::factory()->create(['user_id' => $user->id]);
        /** @var User $user */
        $user = User::find($user->id);
        $this->assertCount(2, $user->userNotifications);
    }

    /**
     * Assert administrator user can be registered.
     */
    public function testRegisterAdminUser(): void
    {
        $this->assertEquals(0, User::count());
        $this->withoutMiddleware()
            ->post('/user', [
                'email' => 'annejan@noprotocol.nl',
                'name' => 'Anne Jan Brouwer',
                'is_admin' => true,
            ]);
        $this->response->assertStatus(200);
        $data = json_decode($this->response->getContent());
        $this->assertObjectHasAttribute('initial_password', $data);
        $this->assertObjectHasAttribute('otp_url', $data);

        $this->assertCount(1, User::all());
        /** @var User $user */
        $user = User::first();
        $this->assertEquals('annejan@noprotocol.nl', $user->email);
        $this->assertEquals('Anne Jan Brouwer', $user->name);
        $this->assertTrue($user->is_admin);
        $this->assertFalse($user->is_auditor);
        $this->assertTrue($user->onboarded);
    }

    /**
     * Assert auditor user can be registered.
     */
    public function testRegisterAuditorUser(): void
    {
        $this->assertEquals(0, User::count());
        $this->withoutMiddleware()
            ->post('/user', [
                'email' => 'annejan@noprotocol.nl',
                'name' => 'Anne Jan Brouwer',
                'is_auditor' => true,
                'is_admin' => false,
            ]);
        $this->response->assertStatus(200);
        $data = json_decode($this->response->getContent());
        $this->assertObjectHasAttribute('initial_password', $data);
        $this->assertObjectHasAttribute('otp_url', $data);

        $this->assertCount(1, User::all());
        /** @var User $user */
        $user = User::first();
        $this->assertEquals('annejan@noprotocol.nl', $user->email);
        $this->assertEquals('Anne Jan Brouwer', $user->name);
        $this->assertFalse($user->is_admin);
        $this->assertTrue($user->is_auditor);
        $this->assertTrue($user->onboarded);
    }

    /**
     * Make sure 2FA URL has sane content
     */
    public function test2faUrl(): void
    {
        $this->withoutMiddleware()
            ->post('/user', [
                'email' => 'annejan@noprotocol.nl',
                'name' => 'Anne Jan Brouwer',
                'is_admin' => true,
            ]);
        $data = json_decode($this->response->getContent());
        $this->assertStringStartsWith('otpauth://totp/', $data->otp_url);
        $this->assertStringContainsString('?secret=', $data->otp_url);
        $this->assertStringContainsString('&issuer=', $data->otp_url);
        $this->assertStringContainsString('&algorithm=SHA1&digits=6&period=30', $data->otp_url);
        $this->assertStringContainsString('annejan', $data->otp_url);
        $this->assertStringNotContainsString('@', $data->otp_url);
    }

    /**
     * Make sure 2FA URL has sane content
     */
    public function testPasswordNotEmpty(): void
    {
        $this->withoutMiddleware()
            ->post('/user', [
                'email' => 'annejan@noprotocol.nl',
                'name' => 'Anne Jan Brouwer',
                'is_admin' => true,
            ]);
        $data = json_decode($this->response->getContent());
        $this->assertGreaterThan(16, strlen($data->initial_password));
    }

    /**
     * Make sure emails are always lowercase
     */
    public function testEmailLowercase(): void
    {
        $user = User::create([
            'email' => 'Brouwer@AnneJan.com',
            'name' => 'Anne Jan Brouwer',
            'password' => Hash::make('password'),
        ]);
        $this->assertEquals('brouwer@annejan.com', $user->email);
    }
}
