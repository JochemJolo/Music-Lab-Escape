<?php

namespace App\Http\Controllers;

use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\Attempt;
use App\Models\PuzzleOption;
use App\Services\ParticipationService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class WaitingRoomController extends Controller
{
    public function show(ParticipationService $participation): Response|RedirectResponse
    {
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
                'chosenAnswer' => $this->chosenAnswer($attempt),
            ]);
        }

        return Inertia::render('play/wait', [
            'playerName' => $player->name,
            'sessionCode' => $session->code,
            'status' => $session->status->value,
            'chosenAnswer' => null,
        ]);
    }

    /**
     * Het label van het gekozen antwoord. Nooit `is_correct`: de speler ziet
     * de uitslag pas bij de onthulling (SPEC-003 AC-5).
     */
    private function chosenAnswer(?Attempt $attempt): ?string
    {
        if ($attempt === null) {
            return null;
        }

        $optionId = $attempt->answer['option_id'] ?? null;

        if (! is_int($optionId)) {
            return null;
        }

        return PuzzleOption::query()->whereKey($optionId)->value('label');
    }
}
