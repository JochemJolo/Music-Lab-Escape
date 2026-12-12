<?php

namespace App\Http\Controllers;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\PuzzleFragment;
use App\Services\ParticipationService;
use App\Services\PuzzleAudioService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * De vier fragmenten van de huidige type C-puzzel zijn voor spelers zelf
 * afspeelbaar (DEC-012: alleen type A-audio is host-only).
 */
class PlayerFragmentAudioController extends Controller
{
    public function show(
        PuzzleFragment $fragment,
        ParticipationService $participation,
        PuzzleAudioService $audio,
    ): BinaryFileResponse {
        $player = $participation->current();

        abort_if($player === null, 403);

        $session = $player->session;

        abort_unless($session->status === SessionStatus::Playing, 403);
        abort_unless($session->phase === SessionPhase::Question, 403);

        $puzzle = $session->currentPuzzle;

        abort_if($puzzle === null || $puzzle->type !== PuzzleType::C, 404);
        abort_unless($fragment->puzzle_id === $puzzle->id, 404);

        $path = $audio->pathForFragment($fragment);

        abort_if($path === null, 404);

        return response()->file($path);
    }
}
