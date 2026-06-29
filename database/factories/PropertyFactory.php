<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $tipo = fake()->randomElement(['torre', 'casa']);

        return [
            'tipo' => $tipo,
            'torre' => $tipo === 'torre' ? fake()->word() : null,
            'apartamento' => $tipo === 'torre' ? fake()->numerify('###') : null,
            'casa_numero' => $tipo === 'casa' ? fake()->numerify('##') : null,
        ];
    }

    public function torre(): static
    {
        return $this->state(fn () => [
            'tipo' => 'torre',
            'torre' => fake()->word(),
            'apartamento' => fake()->numerify('###'),
            'casa_numero' => null,
        ]);
    }

    public function casa(): static
    {
        return $this->state(fn () => [
            'tipo' => 'casa',
            'torre' => null,
            'apartamento' => null,
            'casa_numero' => fake()->numerify('##'),
        ]);
    }
}
