<?php

namespace App\Http\Controllers;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleFragment;
use App\Models\PuzzleOption;
use App\Services\AnswerSummaryService;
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
    public function show(
        ParticipationService $participation,
        AnswerSummaryService $summary,
    ): Response|RedirectResponse {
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
            return $this->reveal($player, $puzzle, $summary);
        }

        if ($player->attempts()->where('puzzle_id', $puzzle->id)->exists()) {
            return redirect()->route('play.wait');
        }

        $puzzle->loadMissing('options');

        /** @var array<string, mixed> $puzzleProps */
        $puzzleProps = [
            'type' => $puzzle->type->value,
            'question' => $puzzle->question,
            'options' => $puzzle->options
                ->map(fn (PuzzleOption $option): array => [
                    'id' => $option->id,
                    'label' => $option->label,
                ])
                ->values(),
        ];

        // Geen `is_correct`, audio of afbeeldingspad: de client mag het
        // antwoord niet kennen vóór de onthulling (SPEC-002 AC-2/AC-5).

        // Type C heeft vier eigen fragmenten die de speler zelf afspeelt
        // (DEC-012); de juiste koppeling gaat niet mee.
        if ($puzzle->type === PuzzleType::C) {
            $puzzle->loadMissing('fragments');

            $puzzleProps['fragments'] = $puzzle->fragments
                ->map(fn (PuzzleFragment $fragment): array => [
                    'id' => $fragment->id,
                    'position' => $fragment->position,
                    'audioUrl' => route('play.fragments.audio', $fragment),
                ])
                ->values();
        }

        return Inertia::render('play/puzzle', [
            'playerName' => $player->name,
            'sessionCode' => $session->code,
            'answerUrl' => route('play.answer'),
            'puzzle' => $puzzleProps,
        ]);
    }

    /**
     * De onthulling: het juiste antwoord en, als de speler had geantwoord,
     * zijn eigen keuze en resultaat (SPEC-004 AC-3).
     */
    private function reveal(Player $player, Puzzle $puzzle, AnswerSummaryService $summary): Response
    {
        $puzzle->loadMissing(['options', 'fragments.correctOption']);

        $attempt = $player->attempts()->where('puzzle_id', $puzzle->id)->first();
        $isPairs = $puzzle->type === PuzzleType::C;

        return Inertia::render('play/reveal', [
            'playerName' => $player->name,
            'sessionCode' => $player->session->code,
            'puzzle' => [
                'type' => $puzzle->type->value,
                'question' => $puzzle->question,
                'correctAnswer' => $isPairs ? null : $summary->correctLabel($puzzle),
                'correctPairs' => $isPairs ? $summary->correctPairs($puzzle) : null,
            ],
            'chosenAnswer' => $attempt !== null && ! $isPairs
                ? $summary->chosenLabel($attempt, $puzzle)
                : null,
            'chosenPairs' => $attempt !== null && $isPairs
                ? $summary->chosenPairs($attempt, $puzzle)
                : null,
            'isCorrect' => $attempt?->is_correct,
        ]);
    }
}
