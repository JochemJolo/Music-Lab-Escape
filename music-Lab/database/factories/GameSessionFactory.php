<?php

namespace Database\Factories;

use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\GameSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameSession>
 */
class GameSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => GameSession::generateCode(),
            'status' => SessionStatus::Waiting,
            'phase' => SessionPhase::Question,
            'puzzle_set_id' => null,
            'current_puzzle_id' => null,
            'host_token_hash' => null,
            'started_at' => null,
            'finished_at' => null,
        ];
    }

    public function playing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SessionStatus::Playing,
            'started_at' => now(),
        ]);
    }

    public function finished(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SessionStatus::Finished,
            'started_at' => now()->subHour(),
            'finished_at' => now(),
        ]);
    }
}
