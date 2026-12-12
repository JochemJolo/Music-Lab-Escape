<?php

namespace App\Http\Controllers;

use App\Exceptions\AnswerNotAllowedException;
use App\Exceptions\InvalidAnswerException;
use App\Http\Requests\SubmitAnswerRequest;
use App\Services\ParticipationService;
use App\Services\PuzzleAnswerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class AnswerController extends Controller
{
    public function store(
        SubmitAnswerRequest $request,
        ParticipationService $participation,
        PuzzleAnswerService $answers,
    ): RedirectResponse {
        $player = $participation->current();

        if ($player === null) {
            // Wie niet meedoet, kan ook geen poging opslaan (SPEC-003).
            abort(403, 'Je doet niet mee aan dit spel.');
        }

        $puzzle = $player->session->currentPuzzle;

        try {
            $answers->submit($player, $puzzle, $request->array('answer'));
        } catch (AnswerNotAllowedException|InvalidAnswerException $exception) {
            throw ValidationException::withMessages([
                'answer' => $exception->getMessage(),
            ]);
        }

        // De uitslag volgt pas bij de onthulling (SPEC-003 AC-5).
        return redirect()->route('play.wait');
    }
}
