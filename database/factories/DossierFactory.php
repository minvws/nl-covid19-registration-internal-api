<?php

namespace Database\Factories;

use App\Models\Dossier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dossier>
 */
class DossierFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Dossier::class;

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
            'bsn_external' => null,
            'synchronised' => $this->faker->boolean,
            'dossier_id' => $this->faker->unique->word,
        ];
    }
}
