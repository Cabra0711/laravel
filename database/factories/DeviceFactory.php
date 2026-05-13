<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' ' . fake()->word(),
            'category' => fake()->randomElement([0, 1, 2]),
            'SKU' => fake()->unique()->numberBetween(10000, 99999),
            'status' => fake()->randomElement([0, 1]),
        ];
    }
}
