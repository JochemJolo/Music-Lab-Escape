<?php

namespace App\Http\Controllers;

use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleOption;
use App\Services\ParticipationService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PuzzleController extends Controller
{
    /**
     * Toont alleen de puzzel van de huidige sessiepositie. Een speler kan
     * geen andere puzzel opvragen (SPEC-002 AC-1).
     */
    public function show(ParticipationService $participation): Response|RedirectResponse
    {
        $player = $participation->current();

        if ($player === null) {
            return redirect()->route('join');
        }

        $session = $player->session;

        if ($session->status === SessionStatus::Finished) {
            return redirect()->route('play.result');
        }

        if ($session->status !== SessionStatus::Playing) {
            return redirect()->route('play.wait');
        }

        $puzzle = $session->currentPuzzle;

        if ($puzzle === null) {
            return redirect()->route('play.wait');
        }

        if ($session->phase === SessionPhase::Revealed) {
            return $this->reveal($player, $puzzle);
        }

        if ($player->attempts()->where('puzzle_id', $puzzle->id)->exists()) {
            return redirect()->route('play.wait');
        }

        return Inertia::render('play/puzzle', [
            'playerName' => $player->name,
            'sessionCode' => $session->code,
            'answerUrl' => route('play.answer'),
            // Geen `is_correct`, audio of afbeeldingspad: de client mag het
            // antwoord niet kennen vóór de onthulling (SPEC-002 AC-2/AC-5).
            'puzzle' => [
                'type' => $puzzle->type->value,
                'question' => $puzzle->question,
                'options' => $puzzle->options
                    ->map(fn (PuzzleOption $option): array => [
                        'id' => $option->id,
                        'label' => $option->label,
                    ])
                    ->values(),
            ],
        ]);
    }

    /**
     * De onthulling: het juiste antwoord en, als de speler had geantwoord,
     * zijn eigen keuze en resultaat (SPEC-004 AC-3).
     */
    private function reveal(Player $player, Puzzle $puzzle): Response
    {
        $puzzle->loadMissing('options');

        $attempt = $player->attempts()->where('puzzle_id', $puzzle->id)->first();
        $correctOption = $puzzle->options->firstWhere('is_correct', true);

        $chosenOption = null;

        if ($attempt !== null) {
            $optionId = $attempt->answer['option_id'] ?? null;

            if (is_int($optionId)) {
                $chosenOption = $puzzle->options->firstWhere('id', $optionId);
            }
        }

        return Inertia::render('play/reveal', [
            'playerName' => $player->name,
            'sessionCode' => $player->session->code,
            'puzzle' => [
                'type' => $puzzle->type->value,
                'question' => $puzzle->question,
                'correctAnswer' => $correctOption?->label,
            ],
            'chosenAnswer' => $chosenOption?->label,
            'isCorrect' => $attempt?->is_correct,
        ]);
    }
}
