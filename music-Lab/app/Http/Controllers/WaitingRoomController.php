<?php

namespace App\Http\Controllers;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\Attempt;
use App\Models\Puzzle;
use App\Services\AnswerSummaryService;
use App\Services\ParticipationService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class WaitingRoomController extends Controller
{
    public function show(
        ParticipationService $participation,
        AnswerSummaryService $summary,
    ): Response|RedirectResponse {
        $player = $participation->current();

        if ($player === null) {
            return redirect()->route('join');
        }

        $session = $player->session;

        // Na de laatste puzzel is er geen wachtkamer meer, maar het eindscherm.
        if ($session->status === SessionStatus::Finished) {
            return redirect()->route('play.result');
        }

        // De speler wacht na het insturen van een antwoord (SCR-10). Wie nog
        // niet heeft geantwoord, hoort op het puzzelscherm te staan.
        if ($session->status === SessionStatus::Playing) {
            if ($session->phase === SessionPhase::Revealed) {
                return redirect()->route('play.show');
            }

            $puzzle = $session->currentPuzzle;
            $attempt = $puzzle === null
                ? null
                : $player->attempts()->where('puzzle_id', $puzzle->id)->first();

            if ($puzzle !== null && $attempt === null) {
                return redirect()->route('play.show');
            }

            return Inertia::render('play/wait', [
                'playerName' => $player->name,
                'sessionCode' => $session->code,
                'status' => $session->status->value,
                ...$this->chosenAnswer($attempt, $puzzle, $summary),
            ]);
        }

        return Inertia::render('play/wait', [
            'playerName' => $player->name,
            'sessionCode' => $session->code,
            'status' => $session->status->value,
            'chosenAnswer' => null,
            'chosenPairs' => null,
        ]);
    }

    /**
     * Wat de speler zelf koos. Nooit `is_correct`: de uitslag komt pas bij
     * de onthulling (SPEC-003 AC-5).
     *
     * @return array{chosenAnswer: string|null, chosenPairs: list<array{position: int, instrument: string}>|null}
     */
    private function chosenAnswer(
        ?Attempt $attempt,
        ?Puzzle $puzzle,
        AnswerSummaryService $summary,
    ): array {
        if ($attempt === null || $puzzle === null) {
            return ['chosenAnswer' => null, 'chosenPairs' => null];
        }

        if ($puzzle->type === PuzzleType::C) {
            return [
                'chosenAnswer' => null,
                'chosenPairs' => $summary->chosenPairs($attempt, $puzzle),
            ];
        }

        return [
            'chosenAnswer' => $summary->chosenLabel($attempt, $puzzle),
            'chosenPairs' => null,
        ];
    }
}
