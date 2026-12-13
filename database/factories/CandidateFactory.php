<?php

namespace Database\Factories;

use App\Models\Election;
use Illuminate\Database\Eloquent\Factories\Factory;

class CandidateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'election_id' => Election::factory(),
            'name' => fake()->name(),
            'party' => fake()->randomElement(['Unity', 'Progress', 'Reform', 'Independent']),
            'description' => fake()->sentence(),
            'manifesto' => fake()->paragraphs(2, true),
        ];
    }
}
