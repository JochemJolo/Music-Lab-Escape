<?php

namespace App\Services;

use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\GameSession;
use Illuminate\Support\Facades\DB;

/**
 * De gedeelde fase-overgangen van een sessie. Alle overgangen zijn
 * idempotent of nemen een rijlock, zodat een dubbelklik of twee laatste
 * inzendingen de sessie niet twee stappen verder zet (DEC-003/006/008).
 */
class GameFlowService
{
    /**
     * question → revealed. Alleen als de sessie speelt en nog in de vraagfase
     * zit; anders gebeurt er niets.
     */
    public function reveal(GameSession $session): void
    {
        GameSession::query()
            ->whereKey($session->id)
            ->where('status', SessionStatus::Playing->value)
            ->where('phase', SessionPhase::Question->value)
            ->update([
                'phase' => SessionPhase::Revealed->value,
                'updated_at' => now(),
            ]);

        $session->refresh();
    }

    /**
     * Na een poging of het verwijderen van een speler: gaat de sessie naar de
     * onthulling zodra alle actieve spelers hebben geantwoord? Niet-beantwoord
     * telt als niet goed (DEC-006, DEC-010).
     */
    public function revealIfComplete(GameSession $session): void
    {
        if ($session->status !== SessionStatus::Playing || $session->phase !== SessionPhase::Question) {
            return;
        }

        $puzzle = $session->currentPuzzle;

        if ($puzzle === null) {
            return;
        }

        $activePlayers = $session->activePlayers()->count();

        // Zonder spelers valt er niets te onthullen; de leerkracht start dan
        // een nieuwe sessie. Voorkomt een lege, vastgelopen sessie.
        if ($activePlayers === 0) {
            return;
        }

        $answeredPlayers = $session->activePlayers()
            ->whereHas('attempts', fn ($query) => $query->where('puzzle_id', $puzzle->id))
            ->count();

        if ($answeredPlayers >= $activePlayers) {
            $this->reveal($session);
        }
    }

    /**
     * revealed → volgende puzzel (question) of, na de laatste, finished.
     * Het rijlock zorgt dat een dubbelklik maar één stap zet.
     */
    public function next(GameSession $session): void
    {
        DB::transaction(function () use ($session): void {
            $locked = GameSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->first();

            if ($locked === null
                || $locked->status !== SessionStatus::Playing
                || $locked->phase !== SessionPhase::Revealed) {
                return;
            }

            $current = $locked->currentPuzzle;

            $next = $locked->puzzleSet
                ?->puzzles()
                ->when($current !== null, fn ($query) => $query->where('position', '>', $current->position))
                ->orderBy('position')
                ->orderBy('id')
                ->first();

            if ($next === null) {
                $locked->update([
                    'status' => SessionStatus::Finished,
                    'finished_at' => now(),
                ]);
            } else {
                $locked->update([
                    'current_puzzle_id' => $next->id,
                    'phase' => SessionPhase::Question,
                ]);
            }
        });

        $session->refresh();
    }
}
