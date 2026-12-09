<?php

namespace App\Services;

use App\Enums\SessionStatus;
use App\Exceptions\PlayerNameTakenException;
use App\Exceptions\SessionNotJoinableException;
use App\Models\GameSession;
use App\Models\Player;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

class ParticipationService
{
    /**
     * De sleutel waaronder het deelname-token in de PHP-sessie staat.
     */
    public const SESSION_KEY = 'player_token';

    /**
     * @throws SessionNotJoinableException
     * @throws PlayerNameTakenException
     */
    public function join(GameSession $session, string $name): Player
    {
        if ($session->status !== SessionStatus::Waiting) {
            throw SessionNotJoinableException::alreadyStarted();
        }

        $name = trim($name);
        $nameKey = Str::lower($name);

        if ($session->players()->where('name_key', $nameKey)->exists()) {
            throw PlayerNameTakenException::inSession($name);
        }

        $token = Str::random(64);

        try {
            $player = $session->players()->create([
                'name' => $name,
                'name_key' => $nameKey,
                'token_hash' => hash('sha256', $token),
                'joined_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            throw PlayerNameTakenException::inSession($name);
        }

        session([self::SESSION_KEY => $token]);

        return $player;
    }

    /**
     * De speler die in deze browser meedoet, of null.
     */
    public function current(): ?Player
    {
        $token = session(self::SESSION_KEY);

        if (! is_string($token) || $token === '') {
            return null;
        }

        return Player::query()
            ->with('session')
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('removed_at')
            ->first();
    }
}
