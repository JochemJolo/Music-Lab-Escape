<?php

namespace App\Services;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Exceptions\GameNotStartableException;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleSet;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\Cookie as SymfonyCookie;

class HostSessionService
{
    /**
     * De hostsleutel staat alleen in deze HttpOnly-cookie op /host (DEC-013).
     */
    public const COOKIE_NAME = 'host_token';

    /**
     * Een week is ruim genoeg voor een les en houdt de sleutel niet eindeloos.
     */
    public const COOKIE_MINUTES = 60 * 24 * 7;

    private const COOKIE_PATH = '/host';

    /**
     * Maak een sessie met een onraadbare hostsleutel.
     *
     * @return array{0: GameSession, 1: string} De sessie en het token voor de cookie.
     */
    public function create(PuzzleSet $puzzleSet): array
    {
        $token = Str::random(64);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $code = GameSession::generateCode();

            if (GameSession::query()->where('code', $code)->exists()) {
                continue;
            }

            try {
                $session = GameSession::query()->create([
                    'code' => $code,
                    'status' => SessionStatus::Waiting,
                    'phase' => SessionPhase::Question,
                    'puzzle_set_id' => $puzzleSet->id,
                    'host_token_hash' => hash('sha256', $token),
                ]);
            } catch (UniqueConstraintViolationException) {
                // Een andere aanvraag was net sneller met dezelfde code.
                continue;
            }

            return [$session, $token];
        }

        throw new RuntimeException('Kon geen unieke sessiecode maken.');
    }

    public function cookie(string $token): SymfonyCookie
    {
        return cookie(
            self::COOKIE_NAME,
            $token,
            self::COOKIE_MINUTES,
            self::COOKIE_PATH,
            null,
            app()->environment('production'),
            true,
            false,
            'lax',
        );
    }

    /**
     * Hoort deze hostsleutel bij deze sessie?
     */
    public function canHost(GameSession $session, ?string $token): bool
    {
        if ($token === null || $token === '' || $session->host_token_hash === null) {
            return false;
        }

        return hash_equals($session->host_token_hash, hash('sha256', $token));
    }

    /**
     * @throws GameNotStartableException
     */
    public function start(GameSession $session): void
    {
        if ($session->status !== SessionStatus::Waiting) {
            throw GameNotStartableException::alreadyStarted();
        }

        $firstPuzzle = $session->puzzleSet()
            ->first()
            ?->puzzles()
            ->orderBy('position')
            ->orderBy('id')
            ->first();

        if ($firstPuzzle === null) {
            throw GameNotStartableException::withoutPuzzles();
        }

        if (! $session->activePlayers()->exists()) {
            throw GameNotStartableException::withoutPlayers();
        }

        // Een puzzel met ongeldige data (bijv. C met drie paren) mag de klas
        // nooit halverwege laten vastlopen; de start wordt geweigerd.
        if ($this->hasInvalidPuzzle($session)) {
            throw GameNotStartableException::invalidPuzzle();
        }

        // Eén atomaire update: een dubbelklik kan de sessie niet twee keer starten.
        $updated = GameSession::query()
            ->whereKey($session->id)
            ->where('status', SessionStatus::Waiting->value)
            ->update([
                'status' => SessionStatus::Playing->value,
                'phase' => SessionPhase::Question->value,
                'current_puzzle_id' => $firstPuzzle->id,
                'started_at' => now(),
                'updated_at' => now(),
            ]);

        if ($updated === 0) {
            throw GameNotStartableException::alreadyStarted();
        }

        $session->refresh();
    }

    /**
     * Controleert de hele set, zodat een latere puzzel de klas niet halverwege
     * laat vastlopen.
     */
    private function hasInvalidPuzzle(GameSession $session): bool
    {
        $puzzleSet = $session->puzzleSet;

        if ($puzzleSet === null) {
            return false;
        }

        return $puzzleSet->puzzles()
            ->with(['options', 'fragments'])
            ->get()
            ->contains(fn (Puzzle $puzzle): bool => ! $this->isValidPuzzle($puzzle));
    }

    private function isValidPuzzle(Puzzle $puzzle): bool
    {
        $options = $puzzle->options;
        $correctOptions = $options->where('is_correct', true)->count();

        return match ($puzzle->type) {
            PuzzleType::A => $options->count() >= 2 && $options->count() <= 4 && $correctOptions === 1,
            PuzzleType::B => $options->count() >= 2 && $correctOptions === 1,
            PuzzleType::C => $this->isValidPairsPuzzle($puzzle),
        };
    }

    /**
     * Type C: precies vier instrumenten en vier fragmenten, elk fragment aan
     * precies één instrument (DEC-007).
     */
    private function isValidPairsPuzzle(Puzzle $puzzle): bool
    {
        $options = $puzzle->options;
        $fragments = $puzzle->fragments;

        if ($options->count() !== 4 || $fragments->count() !== 4) {
            return false;
        }

        $optionIds = $options->pluck('id')->all();
        $correctIds = [];

        foreach ($fragments as $fragment) {
            if ($fragment->audio_path === '') {
                return false;
            }

            if (! in_array($fragment->correct_option_id, $optionIds, true)) {
                return false;
            }

            $correctIds[] = $fragment->correct_option_id;
        }

        return count(array_unique($correctIds)) === $fragments->count();
    }

    /**
     * Verwijderen is zacht: de speler blijft in de database voor de historie,
     * maar telt nergens meer mee en zijn token werkt niet meer (DEC-010).
     */
    public function removePlayer(Player $player): void
    {
        if ($player->removed_at !== null) {
            return;
        }

        $player->forceFill(['removed_at' => now()])->save();
    }
}
