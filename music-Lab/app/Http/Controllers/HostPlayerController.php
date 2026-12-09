<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Models\Player;
use App\Services\HostSessionService;
use Illuminate\Http\RedirectResponse;

class HostPlayerController extends Controller
{
    public function destroy(GameSession $session, Player $player, HostSessionService $hosts): RedirectResponse
    {
        abort_unless($player->game_session_id === $session->id, 404);

        $hosts->removePlayer($player);

        return back();
    }
}
