<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Models\Player;
use App\Services\GameFlowService;
use App\Services\HostSessionService;
use Illuminate\Http\RedirectResponse;

class HostPlayerController extends Controller
{
    public function destroy(
        GameSession $session,
        Player $player,
        HostSessionService $hosts,
        GameFlowService $flow,
    ): RedirectResponse {
        abort_unless($player->game_session_id === $session->id, 404);

        $hosts->removePlayer($player);

        // Als de verwijderde speler de laatste was die nog moest antwoorden,
        // gaat de sessie meteen naar de onthulling (SPEC-004, DEC-010).
        $flow->revealIfComplete($session->refresh());

        return back();
    }
}
