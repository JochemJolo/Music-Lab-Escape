<?php

namespace App\Http\Middleware;

use App\Models\GameSession;
use App\Services\HostSessionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHostSession
{
    public function __construct(private readonly HostSessionService $hosts) {}

    /**
     * Alleen de browser met de hostsleutel van deze sessie mag verder (DEC-013).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->route('session');

        $token = $request->cookie(HostSessionService::COOKIE_NAME);

        if (! $session instanceof GameSession || ! $this->hosts->canHost($session, is_string($token) ? $token : null)) {
            abort(403, 'Deze sessie hoort niet bij jouw browser.');
        }

        return $next($request);
    }
}
