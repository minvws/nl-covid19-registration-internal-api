<?php


use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

/**
 * Class UserTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserTest extends TestCase
{
    use DatabaseMigrations, DatabaseTransactions;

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
            ->post('/administrator', [
                'email' => 'annejan@noprotocol.nl',
                'name' => 'Anne Jan Brouwer',
            ]);
        $this->response->assertStatus(200);
        $data = json_decode($this->response->getContent());
        $this->assertObjectHasAttribute('password', $data);
        $this->assertObjectHasAttribute('2fa', $data);

        $this->assertCount(1, User::all());
        /** @var User $user */
        $user = User::first();
        $this->assertEquals('annejan@noprotocol.nl', $user->email);
        $this->assertEquals('Anne Jan Brouwer', $user->name);
        $this->assertTrue($user->is_admin);
        $this->assertTrue($user->onboarded);
    }

    /**
     * Make sure 2FA URL has sane content
     */
    public function test2faUrl(): void
    {
        $this->withoutMiddleware()
            ->post('/administrator', [
                'email' => 'annejan@noprotocol.nl',
                'name' => 'Anne Jan Brouwer',
            ]);
        $data = json_decode($this->response->getContent());
        $this->assertStringStartsWith('otpauth://totp/', $data->{'2fa'});
        $this->assertStringContainsString('?secret=', $data->{'2fa'});
        $this->assertStringContainsString('&issuer=', $data->{'2fa'});
        $this->assertStringContainsString('&algorithm=SHA1&digits=6&period=30', $data->{'2fa'});
        $this->assertStringContainsString('annejan', $data->{'2fa'});
        $this->assertStringNotContainsString('@', $data->{'2fa'});
    }

    /**
     * Make sure 2FA URL has sane content
     */
    public function testPasswordNotEmpty(): void
    {
        $this->withoutMiddleware()
            ->post('/administrator', [
                'email' => 'annejan@noprotocol.nl',
                'name' => 'Anne Jan Brouwer',
            ]);
        $data = json_decode($this->response->getContent());
        $this->assertGreaterThan(16, strlen($data->password));
    }
}
