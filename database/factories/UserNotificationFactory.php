<?php

namespace Database\Factories;

use App\Models\Model;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\VaccineBatch;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserNotification>
 */
class UserNotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = UserNotification::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'message' => $this->faker->paragraph,
            'registered_at' => Carbon::now()->subHour(),
        ];
    }
}
