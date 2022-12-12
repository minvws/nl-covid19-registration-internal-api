<?php

namespace Database\Factories;

use App\Models\AccountRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AccountRequest>
 */
class AccountRequestFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AccountRequest::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'registration' => $this->faker->sha256,
            'keyid_client' => $this->faker->sha256,
            'keyid_server' => $this->faker->sha256,
        ];
    }
}
