<?php

namespace App\Http\Controllers;

use App\Enums\SessionStatus;
use App\Services\ParticipationService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ResultController extends Controller
{
    /**
     * Het eindscherm na de laatste puzzel: alleen "EINDE" (DEC-003/008).
     */
    public function show(ParticipationService $participation): Response|RedirectResponse
    {
        $player = $participation->current();

        if ($player === null) {
            return redirect()->route('join');
        }

        if ($player->session->status !== SessionStatus::Finished) {
            return redirect()->route('play.show');
        }

        return Inertia::render('finished');
    }
}
