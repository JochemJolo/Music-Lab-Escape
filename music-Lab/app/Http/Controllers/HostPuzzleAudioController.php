<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Services\PuzzleAudioService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HostPuzzleAudioController extends Controller
{
    public function show(GameSession $session, PuzzleAudioService $audio): BinaryFileResponse
    {
        $puzzle = $session->currentPuzzle;

        abort_if($puzzle === null, 404);

        $path = $audio->pathFor($puzzle);

        abort_if($path === null, 404);

        return response()->file($path);
    }
}
