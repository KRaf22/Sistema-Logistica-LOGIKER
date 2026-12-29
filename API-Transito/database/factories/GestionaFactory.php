<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GestionaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'vehiculo_id' => 500,
            'producto_id' => 500,
            'usuario_id' => 350,
            'fecha' => $this->faker->date($format = 'Y-m-d', $max = '2023-12-01'),
            'IDLote' => $this->faker->numberBetween($min = 1, $max = 1000)
        ];
    }
}
