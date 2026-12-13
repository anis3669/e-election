<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ElectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'is_published' => true,
        ];
    }

    public function upcoming(): static
    {
        return $this->state(fn () => ['starts_at' => now()->addDay(), 'ends_at' => now()->addDays(3)]);
    }

    public function closed(): static
    {
        return $this->state(fn () => ['starts_at' => now()->subDays(3), 'ends_at' => now()->subDay()]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
