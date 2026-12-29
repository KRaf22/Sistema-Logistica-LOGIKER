<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReparteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'producto_id' => 100,
            'vehiculo_id' => 100,
            'almacen_id' => 100,
            'fechaReparto' => now()->format('Y-m-d'),
        ];
    }
}
