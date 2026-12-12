<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\Puzzle;
use App\Models\PuzzleFragment;

/**
 * Zet een opgeslagen antwoord om naar wat de schermen tonen. Nooit
 * `is_correct`: dat komt uit de poging, niet uit de weergave.
 */
class AnswerSummaryService
{
    public function correctLabel(Puzzle $puzzle): ?string
    {
        $puzzle->loadMissing('options');

        return $puzzle->options->firstWhere('is_correct', true)?->label;
    }

    public function chosenLabel(Attempt $attempt, Puzzle $puzzle): ?string
    {
        $puzzle->loadMissing('options');

        $optionId = $attempt->answer['option_id'] ?? null;

        if (! is_int($optionId)) {
            return null;
        }

        return $puzzle->options->firstWhere('id', $optionId)?->label;
    }

    /**
     * Het juiste fragment → instrument per fragment, op fragmentvolgorde.
     *
     * @return list<array{position: int, instrument: string}>
     */
    public function correctPairs(Puzzle $puzzle): array
    {
        $puzzle->loadMissing('fragments.correctOption');

        return array_values(
            $puzzle->fragments
                ->map(fn (PuzzleFragment $fragment): array => [
                    'position' => $fragment->position,
                    'instrument' => $fragment->correctOption->label,
                ])
                ->all(),
        );
    }

    /**
     * De koppelingen die de speler instuurde, op fragmentvolgorde.
     *
     * @return list<array{position: int, instrument: string}>
     */
    public function chosenPairs(Attempt $attempt, Puzzle $puzzle): array
    {
        $puzzle->loadMissing(['options', 'fragments']);

        $pairs = $attempt->answer['pairs'] ?? null;

        if (! is_array($pairs)) {
            return [];
        }

        $fragments = $puzzle->fragments->keyBy('id');
        $options = $puzzle->options->keyBy('id');

        $chosen = [];

        foreach ($pairs as $pair) {
            if (! is_array($pair)) {
                continue;
            }

            $fragmentId = $pair['fragment_id'] ?? null;
            $optionId = $pair['option_id'] ?? null;

            if (! is_int($fragmentId) || ! is_int($optionId)) {
                continue;
            }

            $fragment = $fragments->get($fragmentId);
            $option = $options->get($optionId);

            if ($fragment === null || $option === null) {
                continue;
            }

            $chosen[] = [
                'position' => $fragment->position,
                'instrument' => $option->label,
            ];
        }

        usort($chosen, fn (array $left, array $right): int => $left['position'] <=> $right['position']);

        return $chosen;
    }
}
