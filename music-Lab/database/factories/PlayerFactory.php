<?php

namespace Database\Factories;

use App\Models\GameSession;
use App\Models\Player;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Player>
 */
class PlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::limit(fake()->firstName(), 20, '');

        return [
            'game_session_id' => GameSession::factory(),
            'name' => $name,
            'name_key' => Str::lower($name),
            'token_hash' => hash('sha256', Str::random(64)),
            'joined_at' => now(),
            'removed_at' => null,
        ];
    }
}
