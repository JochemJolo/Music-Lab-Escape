<?php

namespace App\Services;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Exceptions\AnswerNotAllowedException;
use App\Exceptions\InvalidAnswerException;
use App\Models\Attempt;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleFragment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Beoordeelt en bewaart één antwoord. De client krijgt het juiste antwoord
 * nooit terug vóór de onthulling.
 */
class PuzzleAnswerService
{
    public function __construct(private readonly GameFlowService $flow) {}

    /**
     * @param  array<string, mixed>  $answer
     *
     * @throws AnswerNotAllowedException
     * @throws InvalidAnswerException
     */
    public function submit(Player $player, ?Puzzle $puzzle, array $answer): Attempt
    {
        try {
            return DB::transaction(function () use ($player, $puzzle, $answer): Attempt {
                // Het rijlock serialiseert de laatste inzendingen: de tweede
                // ziet de poging van de eerste en kan de onthulling precies
                // één keer triggeren (SPEC-004 AC-2).
                $session = GameSession::query()
                    ->whereKey($player->game_session_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($session->status === SessionStatus::Finished) {
                    throw AnswerNotAllowedException::finished();
                }

                if ($session->status !== SessionStatus::Playing) {
                    throw AnswerNotAllowedException::notStarted();
                }

                if ($session->phase !== SessionPhase::Question) {
                    throw AnswerNotAllowedException::revealed();
                }

                if ($puzzle === null) {
                    throw AnswerNotAllowedException::noCurrentPuzzle();
                }

                if ($session->current_puzzle_id !== $puzzle->id) {
                    throw AnswerNotAllowedException::notCurrentPuzzle();
                }

                if ($player->attempts()->where('puzzle_id', $puzzle->id)->exists()) {
                    throw AnswerNotAllowedException::alreadyAnswered();
                }

                $attempt = match ($puzzle->type) {
                    PuzzleType::A, PuzzleType::B => $this->submitOption($player, $puzzle, $answer),
                    PuzzleType::C => $this->submitPairs($player, $puzzle, $answer),
                };

                $this->flow->revealIfComplete($session);

                return $attempt;
            });
        } catch (UniqueConstraintViolationException) {
            // Twee gelijktijdige inzendingen van dezelfde speler: de
            // databaseindex beslist.
            throw AnswerNotAllowedException::alreadyAnswered();
        }
    }

    /**
     * @param  array<string, mixed>  $answer
     */
    private function submitOption(Player $player, Puzzle $puzzle, array $answer): Attempt
    {
        $optionId = $answer['option_id'] ?? null;

        if (! is_int($optionId)) {
            throw InvalidAnswerException::chooseOption();
        }

        $option = $puzzle->options()->whereKey($optionId)->first();

        if ($option === null) {
            throw AnswerNotAllowedException::optionNotInPuzzle();
        }

        return $player->attempts()->create([
            'puzzle_id' => $puzzle->id,
            'answer' => ['option_id' => $option->id],
            'is_correct' => $option->is_correct,
        ]);
    }

    /**
     * Type C: vier fragment → instrument-paren; alleen vier van vier goed
     * is goed (DEC-007).
     *
     * @param  array<string, mixed>  $answer
     */
    private function submitPairs(Player $player, Puzzle $puzzle, array $answer): Attempt
    {
        $pairs = $answer['pairs'] ?? null;

        if (! is_array($pairs) || count($pairs) !== 4) {
            throw InvalidAnswerException::incompletePairs();
        }

        $fragments = $puzzle->fragments()->get()->keyBy('id');
        $options = $puzzle->options()->get()->keyBy('id');

        if ($fragments->count() !== 4 || $options->count() !== 4) {
            throw InvalidAnswerException::incompletePairs();
        }

        $normalized = [];
        $seenFragments = [];
        $seenOptions = [];
        $allCorrect = true;

        foreach ($pairs as $pair) {
            if (! is_array($pair)) {
                throw InvalidAnswerException::incompletePairs();
            }

            $fragmentId = $pair['fragment_id'] ?? null;
            $optionId = $pair['option_id'] ?? null;

            if (! is_int($fragmentId) || ! is_int($optionId)) {
                throw InvalidAnswerException::incompletePairs();
            }

            $fragment = $fragments->get($fragmentId);
            $option = $options->get($optionId);

            if (! $fragment instanceof PuzzleFragment || $option === null) {
                throw AnswerNotAllowedException::optionNotInPuzzle();
            }

            if (isset($seenFragments[$fragmentId]) || isset($seenOptions[$optionId])) {
                throw InvalidAnswerException::duplicatePair();
            }

            $seenFragments[$fragmentId] = true;
            $seenOptions[$optionId] = true;

            $normalized[] = [
                'fragment_id' => $fragmentId,
                'option_id' => $optionId,
                'position' => $fragment->position,
            ];

            if ($fragment->correct_option_id !== $optionId) {
                $allCorrect = false;
            }
        }

        if (count($seenFragments) !== $fragments->count()) {
            throw InvalidAnswerException::incompletePairs();
        }

        usort(
            $normalized,
            fn (array $left, array $right): int => $left['position'] <=> $right['position'],
        );

        $pairs = array_map(
            fn (array $pair): array => [
                'fragment_id' => $pair['fragment_id'],
                'option_id' => $pair['option_id'],
            ],
            $normalized,
        );

        return $player->attempts()->create([
            'puzzle_id' => $puzzle->id,
            'answer' => ['pairs' => $pairs],
            'is_correct' => $allCorrect,
        ]);
    }
}
