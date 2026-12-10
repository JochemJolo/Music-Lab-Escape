<?php

namespace App\Services;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Exceptions\AnswerNotAllowedException;
use App\Models\Attempt;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\Puzzle;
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
     * @throws AnswerNotAllowedException
     */
    public function submit(Player $player, ?Puzzle $puzzle, int $optionId): Attempt
    {
        try {
            return DB::transaction(function () use ($player, $puzzle, $optionId): Attempt {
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

                $attempt = $player->attempts()->create([
                    'puzzle_id' => $puzzle->id,
                    'answer' => ['option_id' => $option->id],
                    'is_correct' => $option->is_correct,
                ]);

                $this->flow->revealIfComplete($session);

                return $attempt;
            });
        } catch (UniqueConstraintViolationException) {
            // Twee gelijktijdige inzendingen van dezelfde speler: de
            // databaseindex beslist.
            throw AnswerNotAllowedException::alreadyAnswered();
        }
    }
}
