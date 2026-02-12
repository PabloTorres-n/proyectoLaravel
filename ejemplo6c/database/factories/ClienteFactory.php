<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'nombre' => fake()->name(),
            'ap_paterno' => fake()->lastname(),
            'ap_materno' => fake()->lastname(),
            'RFC' => fake()->ssn(),
            'telefono' => fake()->phonenumber(),
            'email' => fake()->email(),
        ];
    }
}
