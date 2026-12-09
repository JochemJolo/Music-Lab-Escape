<?php

namespace Database\Factories;

use App\Enums\PuzzleType;
use App\Models\Puzzle;
use App\Models\PuzzleSet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Puzzle>
 */
class PuzzleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'puzzle_set_id' => PuzzleSet::factory(),
            'type' => PuzzleType::A,
            'question' => 'Welk instrument hoor je?',
            'audio_path' => null,
            'image_path' => null,
            'position' => 1,
        ];
    }

    public function ofType(PuzzleType $type): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => $type,
        ]);
    }

    public function withAudio(string $path = 'placeholder-tone.wav'): static
    {
        return $this->state(fn (array $attributes) => [
            'audio_path' => $path,
        ]);
    }
}
