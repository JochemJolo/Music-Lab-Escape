<?php

namespace App\Models;

use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use Database\Factories\GameSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property SessionStatus $status
 * @property SessionPhase $phase
 * @property int|null $puzzle_set_id
 * @property int|null $current_puzzle_id
 * @property string|null $host_token_hash
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read PuzzleSet|null $puzzleSet
 * @property-read Puzzle|null $currentPuzzle
 */
#[Fillable(['code', 'status', 'phase', 'puzzle_set_id', 'current_puzzle_id', 'host_token_hash', 'started_at', 'finished_at'])]
class GameSession extends Model
{
    /** @use HasFactory<GameSessionFactory> */
    use HasFactory;

    /**
     * Letters en cijfers die je moeilijk kunt verwisselen (geen I, O, 0 of 1).
     */
    private const CODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected function casts(): array
    {
        return [
            'status' => SessionStatus::class,
            'phase' => SessionPhase::class,
            'started_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * De spelers die nog meedoen; verwijderde spelers tellen niet mee (DEC-010).
     *
     * @return HasMany<Player, $this>
     */
    public function activePlayers(): HasMany
    {
        return $this->players()->whereNull('removed_at');
    }

    /**
     * @return BelongsTo<PuzzleSet, $this>
     */
    public function puzzleSet(): BelongsTo
    {
        return $this->belongsTo(PuzzleSet::class);
    }

    /**
     * @return BelongsTo<Puzzle, $this>
     */
    public function currentPuzzle(): BelongsTo
    {
        return $this->belongsTo(Puzzle::class, 'current_puzzle_id');
    }

    public function isWaiting(): bool
    {
        return $this->status === SessionStatus::Waiting;
    }

    /**
     * Een korte code om over te typen: 6 tekens uit een eenduidig alfabet.
     */
    public static function generateCode(): string
    {
        $code = '';

        for ($position = 0; $position < 6; $position++) {
            $code .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
        }

        return $code;
    }
}
