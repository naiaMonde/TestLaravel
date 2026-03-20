<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CampusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'description' => $this->faker->city(),
            'email'       => $this->faker->unique()->companyEmail(),
            'type'        => $this->faker->randomElement(['principal', 'annexe']),
        ];
    }
}
