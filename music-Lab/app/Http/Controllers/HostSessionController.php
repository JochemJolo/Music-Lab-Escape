<?php

namespace App\Http\Controllers;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Exceptions\GameNotStartableException;
use App\Http\Requests\StoreGameSessionRequest;
use App\Models\Attempt;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\PuzzleSet;
use App\Services\AnswerSummaryService;
use App\Services\GameFlowService;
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

    public function show(
        GameSession $session,
        PuzzleAudioService $audio,
        AnswerSummaryService $summary,
    ): Response {
        // Ook de leerkracht ziet na de laatste puzzel hetzelfde eindscherm.
        if ($session->status === SessionStatus::Finished) {
            return Inertia::render('finished');
        }

        $session->load(['puzzleSet', 'currentPuzzle.options', 'currentPuzzle.fragments.correctOption']);

        $players = $session->activePlayers()
            ->orderBy('joined_at')
            ->orderBy('id')
            ->get(['id', 'name']);

        $puzzleCount = $session->puzzleSet?->puzzles()->count() ?? 0;

        $isPlaying = $session->status === SessionStatus::Playing;
        $isQuestion = $isPlaying && $session->phase === SessionPhase::Question;
        $isRevealed = $isPlaying && $session->phase === SessionPhase::Revealed;

        $attempts = collect();

        if ($isPlaying && $session->currentPuzzle !== null) {
            $attempts = Attempt::query()
                ->where('puzzle_id', $session->currentPuzzle->id)
                ->whereIn('player_id', $players->pluck('id'))
                ->get()
                ->keyBy('player_id');
        }

        $activeCount = $players->count();
        $answeredCount = $attempts->count();
        $correctCount = $attempts->where('is_correct', true)->count();

        // Het juiste antwoord gaat pas mee in de onthulling (SPEC-004 AC-4).
        $correctAnswer = null;
        $correctPairs = null;

        if ($isRevealed && $session->currentPuzzle !== null) {
            if ($session->currentPuzzle->type === PuzzleType::C) {
                $correctPairs = $summary->correctPairs($session->currentPuzzle);
            } else {
                $correctAnswer = $summary->correctLabel($session->currentPuzzle);
            }
        }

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
                'canForce' => $isQuestion && $answeredCount < $activeCount,
                'currentPuzzle' => $session->currentPuzzle === null ? null : [
                    'position' => $session->currentPuzzle->position,
                    'type' => $session->currentPuzzle->type->value,
                    'question' => $session->currentPuzzle->question,
                ],
                'correctAnswer' => $correctAnswer,
                'correctPairs' => $correctPairs,
                'statistics' => $isRevealed && $session->currentPuzzle !== null ? [
                    'correct' => $correctCount,
                    'active' => $activeCount,
                    'unanswered' => max(0, $activeCount - $answeredCount),
                ] : null,
                'audioUrl' => $session->currentPuzzle !== null
                    && $isPlaying
                    && $audio->pathFor($session->currentPuzzle) !== null
                        ? route('host.sessions.audio', $session)
                        : null,
            ],
            'players' => $players
                ->map(fn (Player $player): array => [
                    'id' => $player->id,
                    'name' => $player->name,
                    'deleteUrl' => route('host.sessions.players.destroy', [$session, $player]),
                    'hasAnswered' => $isPlaying && $attempts->has($player->id),
                ])
                ->values(),
            'startUrl' => route('host.sessions.start', $session),
            'revealUrl' => route('host.sessions.reveal', $session),
            'nextUrl' => route('host.sessions.next', $session),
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

    public function reveal(GameSession $session, GameFlowService $flow): RedirectResponse
    {
        $flow->reveal($session);

        return back();
    }

    public function next(GameSession $session, GameFlowService $flow): RedirectResponse
    {
        $flow->next($session);

        // Altijd terug naar het sessiescherm (of het eindscherm na de laatste
        // puzzel), ook als de Referer ontbreekt of verouderd is.
        return redirect()->route('host.sessions.show', $session);
    }
}
