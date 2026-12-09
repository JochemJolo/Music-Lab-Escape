<?php

namespace Database\Factories;

use App\Models\PuzzleSet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PuzzleSet>
 */
class PuzzleSetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Set '.Str::upper(Str::random(6)),
            'description' => null,
        ];
    }
}
