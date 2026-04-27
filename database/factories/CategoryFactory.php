<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->sentence(2);

        return [
            'name' => rtrim($name, '.'),
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(),
        ];
    }
}