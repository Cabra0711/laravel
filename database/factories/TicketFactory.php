<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\TIcketStatus;
use App;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'date' => now(), // La fecha del reporte
            'status' => fake()->randomElement(TIcketStatus::cases()),
            'user_id' => App\Models\User::factory(),
            'device_id' => Device::factory(),
        ];
    }
}
