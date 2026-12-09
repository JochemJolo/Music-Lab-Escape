<?php

namespace App\Services;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Exceptions\AnswerNotAllowedException;
use App\Models\Attempt;
use App\Models\Player;
use App\Models\Puzzle;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Beoordeelt en bewaart één antwoord. De client krijgt het juiste antwoord
 * nooit terug vóór de onthulling.
 */
class PuzzleAnswerService
{
    /**
     * @throws AnswerNotAllowedException
     */
    public function submit(Player $player, ?Puzzle $puzzle, int $optionId): Attempt
    {
        $session = $player->session;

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

        // Type A is als eerste gebouwd; B en C volgen in een latere slice.
        if ($puzzle->type !== PuzzleType::A) {
            throw AnswerNotAllowedException::unsupportedType();
        }

        $option = $puzzle->options()->whereKey($optionId)->first();

        if ($option === null) {
            throw AnswerNotAllowedException::optionNotInPuzzle();
        }

        if ($player->attempts()->where('puzzle_id', $puzzle->id)->exists()) {
            throw AnswerNotAllowedException::alreadyAnswered();
        }

        try {
            return $player->attempts()->create([
                'puzzle_id' => $puzzle->id,
                'answer' => ['option_id' => $option->id],
                'is_correct' => $option->is_correct,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Twee gelijktijdige inzendingen: de databaseindex beslist.
            throw AnswerNotAllowedException::alreadyAnswered();
        }
    }
}
