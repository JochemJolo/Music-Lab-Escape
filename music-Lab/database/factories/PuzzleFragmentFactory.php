<?php

namespace Database\Factories;

use App\Models\Puzzle;
use App\Models\PuzzleFragment;
use App\Models\PuzzleOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PuzzleFragment>
 *
 * Let op: geef bij gebruik een `puzzle_id` en een `correct_option_id` mee
 * die bij dezelfde puzzel horen. De factory kan die koppeling niet raden.
 */
class PuzzleFragmentFactory extends Factory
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
            'audio_path' => 'placeholder-tone.wav',
            'correct_option_id' => PuzzleOption::factory(),
            'position' => 1,
        ];
    }
}
