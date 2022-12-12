<?php

namespace Database\Factories;

use App\Models\VaccineBatch;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VaccineBatch>
 */
class VaccineBatchFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = VaccineBatch::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'hpk_code' => substr($this->faker->sha256, 8),
            'product_name' => $this->faker->name,
            'lot_number' => $this->faker->numberBetween(10000, 99999),
            'entry_date' => Carbon::createFromTimestamp("1600000000")->subDays(10),
            'expiration_date' => Carbon::createFromTimestamp("1600000000")->addDays(10),
        ];
    }
}
