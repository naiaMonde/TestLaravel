<?php
// database/factories/VoitureFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VoitureFactory extends Factory
{
    public function definition()
    {
        return [
            'modele'    => $this->faker->word(),
            'nb_places' => $this->faker->numberBetween(2, 7),
        ];
    }
}