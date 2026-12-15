<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\DevCommands;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRateLimiting();
        $this->configureDevServer();
    }

    /**
     * `composer dev` luistert standaard alleen op 127.0.0.1. Bind op alle
     * netwerkinterfaces, zodat tablets en telefoons op hetzelfde netwerk de
     * site kunnen openen (de Vite-server doet hetzelfde in vite.config.ts).
     */
    protected function configureDevServer(): void
    {
        if (app()->runningInConsole()) {
            DevCommands::register('php artisan serve --host=0.0.0.0 --port=8000', 'server');
        }
    }

    /**
     * Sessies aanmaken is rate-limited (SPEC-006 AC-15). De melding is
     * Nederlands, zodat de leerkracht weet wat er aan de hand is.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('host-sessions', fn (Request $request): Limit => Limit::perMinute(10)
            ->by($request->ip())
            ->response(fn (Request $request, array $headers) => redirect()
                ->route('host.sessions.create')
                ->withErrors([
                    'puzzle_set_id' => 'Je hebt te veel sessies achter elkaar gestart. Probeer het over een minuut opnieuw.',
                ])
                ->withHeaders($headers)));

        // Antwoorden zijn rate-limited per browsersessie, zodat één speler
        // niet tientallen pogingen kan blijven sturen (TO §3).
        RateLimiter::for('answers', fn (Request $request): Limit => Limit::perMinute(60)
            ->by($request->session()->getId())
            ->response(fn (Request $request, array $headers) => redirect()
                ->route('play.show')
                ->withErrors([
                    'answer' => 'Je antwoordt te snel. Probeer het zo meteen opnieuw.',
                ])
                ->withHeaders($headers)));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
