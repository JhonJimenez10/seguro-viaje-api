<?php

namespace Database\Factories;

use App\Models\Insured;
use Illuminate\Database\Eloquent\Factories\Factory;

class InsuredFactory extends Factory
{
    protected $model = Insured::class;

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'identification_number' => $this->faker->unique()->numerify('##########'),
            'email' => $this->faker->unique()->safeEmail(),
            'birth_date' => $this->faker->dateTimeBetween('-70 years', '-18 years'),
        ];
    }
}