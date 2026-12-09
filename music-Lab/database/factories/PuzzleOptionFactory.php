<?php

namespace Database\Factories;

use App\Models\Puzzle;
use App\Models\PuzzleOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PuzzleOption>
 */
class PuzzleOptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'puzzle_id' => Puzzle::factory(),
            'label' => fake()->randomElement(['Trompet', 'Viool', 'Dwarsfluit', 'Drum']),
            'image_path' => null,
            'is_correct' => false,
            'position' => 1,
        ];
    }

    public function correct(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_correct' => true,
        ]);
    }
}
