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
}
