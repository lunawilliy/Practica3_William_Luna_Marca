<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'method' => $this->faker->randomElement(['cash', 'card', 'transfer']),
            'amount' => 0,
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed']),
            'paid_at' => function (array $attributes) {
                return $attributes['status'] === 'completed' ? now() : null;
            },
        ];
    }
}