<?php

namespace App\Http\Controllers;

use App\Exceptions\PlayerNameTakenException;
use App\Exceptions\SessionNotJoinableException;
use App\Http\Requests\JoinSessionRequest;
use App\Models\GameSession;
use App\Services\ParticipationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class JoinController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('join');
    }

    public function store(JoinSessionRequest $request, ParticipationService $participation): RedirectResponse
    {
        $session = GameSession::query()
            ->where('code', $request->string('code')->toString())
            ->first();

        if ($session === null) {
            throw ValidationException::withMessages([
                'code' => 'Deze code bestaat niet. Kijk goed en probeer het opnieuw.',
            ]);
        }

        try {
            $participation->join($session, $request->string('name')->toString());
        } catch (SessionNotJoinableException $exception) {
            throw ValidationException::withMessages([
                'code' => $exception->getMessage(),
            ]);
        } catch (PlayerNameTakenException $exception) {
            throw ValidationException::withMessages([
                'name' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('play.wait');
    }
}
