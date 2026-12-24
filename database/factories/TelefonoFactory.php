<?php

namespace Database\Factories;

use App\Models\Telefono;
use App\Models\Marca;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Telefono>
 */
class TelefonoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'marca_id'       => Marca::inRandomOrder()->value('id'),
            'modelo'         => fake()->randomElement(['Nova', 'Edge', 'Find', 'Zen']) . ' ' . fake()->unique()->numberBetween(10, 99),
            'almacenamiento' => fake()->randomElement([128, 256, 512]),
            'color'          => fake()->randomElement(['Negro', 'Blanco', 'Azul', 'Titanio', 'Verde']),
            'precio'         => fake()->randomFloat(2, 149, 1499),
            'descuento'      => fake()->randomElement([0, 0, 10, 15, 20]),
            'stock'          => fake()->numberBetween(0, 25),
            'lanzamiento'    => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'destacado'      => fake()->boolean(30), // 30% de probabilidad de ser destacado
        ];
    }
}
