<?php

namespace App\Http\Controllers;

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

        return Inertia::render('play/wait', [
            'playerName' => $player->name,
            'sessionCode' => $player->session->code,
        ]);
    }
}
