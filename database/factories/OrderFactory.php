<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'status' => $this->faker->randomElement(['pending', 'processing', 'completed', 'cancelled']),
            'total' => 0,
            'notes' => $this->faker->optional()->sentence(),
            'ordered_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}