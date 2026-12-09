<?php

namespace App\Http\Controllers;

use App\Enums\SessionStatus;
use App\Exceptions\GameNotStartableException;
use App\Http\Requests\StoreGameSessionRequest;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\PuzzleSet;
use App\Services\HostSessionService;
use App\Services\PuzzleAudioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class HostSessionController extends Controller
{
    public function create(): Response
    {
        $puzzleSets = PuzzleSet::query()
            ->orderBy('name')
            ->get()
            ->map(fn (PuzzleSet $puzzleSet): array => [
                'id' => $puzzleSet->id,
                'name' => $puzzleSet->name,
                'description' => $puzzleSet->description,
                'puzzleCount' => $puzzleSet->puzzles()->count(),
            ]);

        return Inertia::render('host/create', [
            'puzzleSets' => $puzzleSets,
        ]);
    }

    public function store(StoreGameSessionRequest $request, HostSessionService $hosts): RedirectResponse
    {
        $puzzleSet = PuzzleSet::query()->findOrFail($request->integer('puzzle_set_id'));

        [$session, $token] = $hosts->create($puzzleSet);

        return redirect()
            ->route('host.sessions.show', $session)
            ->withCookie($hosts->cookie($token));
    }

    public function show(GameSession $session, PuzzleAudioService $audio): Response
    {
        $session->load(['puzzleSet', 'currentPuzzle']);

        $players = $session->activePlayers()
            ->orderBy('joined_at')
            ->orderBy('id')
            ->get(['id', 'name']);

        $puzzleCount = $session->puzzleSet?->puzzles()->count() ?? 0;

        $audioUrl = $session->currentPuzzle !== null
            && $session->status === SessionStatus::Playing
            && $audio->pathFor($session->currentPuzzle) !== null
                ? route('host.sessions.audio', $session)
                : null;

        return Inertia::render('host/show', [
            'session' => [
                'id' => $session->id,
                'code' => $session->code,
                'status' => $session->status->value,
                'phase' => $session->phase->value,
                'puzzleCount' => $puzzleCount,
                'canStart' => $session->status === SessionStatus::Waiting
                    && $players->isNotEmpty()
                    && $puzzleCount > 0,
                'currentPuzzle' => $session->currentPuzzle === null ? null : [
                    'position' => $session->currentPuzzle->position,
                    'type' => $session->currentPuzzle->type->value,
                    'question' => $session->currentPuzzle->question,
                ],
                'audioUrl' => $audioUrl,
            ],
            'players' => $players
                ->map(fn (Player $player): array => [
                    'id' => $player->id,
                    'name' => $player->name,
                    'deleteUrl' => route('host.sessions.players.destroy', [$session, $player]),
                ])
                ->values(),
            'startUrl' => route('host.sessions.start', $session),
        ]);
    }

    public function start(GameSession $session, HostSessionService $hosts): RedirectResponse
    {
        try {
            $hosts->start($session);
        } catch (GameNotStartableException $exception) {
            throw ValidationException::withMessages([
                'start' => $exception->getMessage(),
            ]);
        }

        return back();
    }
}
