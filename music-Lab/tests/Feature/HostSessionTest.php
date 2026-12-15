<?php

namespace Tests\Feature;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleOption;
use App\Models\PuzzleSet;
use App\Services\HostSessionService;
use App\Services\ParticipationService;
use App\Services\PuzzleAudioService;
use Database\Seeders\PuzzleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HostSessionTest extends TestCase
{
    use RefreshDatabase;

    private const HOST_TOKEN = 'test-host-token';

    public function test_create_screen_is_available_without_login(): void
    {
        PuzzleSet::factory()->create(['name' => 'Instrumenten']);

        $this->get(route('host.sessions.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('host/create')
                ->has('puzzleSets', 1)
                ->where('puzzleSets.0.name', 'Instrumenten')
                ->where('puzzleSets.0.puzzleCount', 0));
    }

    public function test_guest_can_create_a_session_with_a_puzzle_set_and_receives_a_host_cookie(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();

        $response = $this->post(route('host.sessions.store'), [
            'puzzle_set_id' => $puzzleSet->id,
        ]);

        $session = GameSession::query()->sole();

        $response->assertRedirect(route('host.sessions.show', $session));

        $cookie = $response->getCookie(HostSessionService::COOKIE_NAME, true);

        $this->assertNotNull($cookie);
        $this->assertSame('/host', $cookie->getPath());
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame('lax', $cookie->getSameSite());
        $this->assertSame(hash('sha256', $cookie->getValue()), $session->host_token_hash);
        $this->assertSame($puzzleSet->id, $session->puzzle_set_id);
        $this->assertSame(SessionStatus::Waiting, $session->status);

        // De hostsleutel staat nooit in de pagina of de URL (AC-13).
        $this->withCookie(HostSessionService::COOKIE_NAME, $cookie->getValue())
            ->get(route('host.sessions.show', $session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->missing('hostToken')->missing('host_token'))
            ->assertDontSee($cookie->getValue());
    }

    public function test_session_codes_are_short_unique_and_not_sequential(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();

        $codes = [];

        for ($i = 0; $i < 25; $i++) {
            [$session] = app(HostSessionService::class)->create($puzzleSet);
            $codes[] = $session->code;
        }

        $this->assertCount(25, array_unique($codes));

        foreach ($codes as $code) {
            $this->assertMatchesRegularExpression('/^[ABCDEFGHJKLMNPQRSTUVWXYZ23456789]{6}$/', $code);
        }
    }

    public function test_session_screen_shows_the_code_and_thirty_active_players(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        Puzzle::factory()->create(['puzzle_set_id' => $puzzleSet->id]);
        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session, 'Verwijderd');
        Player::query()->where('name', 'Verwijderd')->sole()->update(['removed_at' => now()]);

        for ($i = 1; $i <= 30; $i++) {
            $this->addPlayer($session, 'Speler '.$i);
        }

        $this->asHost()
            ->get(route('host.sessions.show', $session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('host/show')
                ->where('session.code', $session->code)
                ->where('session.canStart', true)
                ->has('players', 30));
    }

    public function test_host_screen_and_actions_require_the_host_cookie(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $session = $this->hostSession($puzzleSet);
        $player = $this->addPlayer($session);

        $this->get(route('host.sessions.show', $session))->assertForbidden();
        $this->post(route('host.sessions.start', $session))->assertForbidden();
        $this->get(route('host.sessions.audio', $session))->assertForbidden();
        $this->delete(route('host.sessions.players.destroy', [$session, $player]))->assertForbidden();

        $this->withCookie(HostSessionService::COOKIE_NAME, 'verkeerde-sleutel')
            ->get(route('host.sessions.show', $session))
            ->assertForbidden();

        $otherSet = PuzzleSet::factory()->create();
        $otherSession = $this->hostSession($otherSet);
        $this->withCookie(HostSessionService::COOKIE_NAME, self::HOST_TOKEN)
            ->get(route('host.sessions.show', $otherSession))
            ->assertOk();

        $this->assertNull($player->refresh()->removed_at);
        $this->assertSame(SessionStatus::Waiting, $session->refresh()->status);
    }

    public function test_game_starts_with_the_first_puzzle_and_only_once(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $first = $this->typeAPuzzle($puzzleSet, position: 1);
        $this->typeAPuzzle($puzzleSet, position: 2);
        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session);

        $this->asHost()
            ->post(route('host.sessions.start', $session))
            ->assertRedirect();

        $session->refresh();

        $this->assertSame(SessionStatus::Playing, $session->status);
        $this->assertSame(SessionPhase::Question, $session->phase);
        $this->assertSame($first->id, $session->current_puzzle_id);
        $this->assertNotNull($session->started_at);

        $this->post(route('host.sessions.start', $session))
            ->assertSessionHasErrors([
                'start' => 'Dit spel is al begonnen.',
            ]);

        $this->assertSame($first->id, $session->refresh()->current_puzzle_id);
        $this->assertDatabaseCount('game_sessions', 1);
    }

    public function test_game_cannot_start_without_players(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        Puzzle::factory()->create(['puzzle_set_id' => $puzzleSet->id]);
        $session = $this->hostSession($puzzleSet);

        $this->asHost()
            ->post(route('host.sessions.start', $session))
            ->assertSessionHasErrors([
                'start' => 'Er is nog niemand. Laat spelers meedoen met de code.',
            ]);

        $this->assertSame(SessionStatus::Waiting, $session->refresh()->status);
        $this->assertNull($session->current_puzzle_id);
    }

    public function test_game_cannot_start_after_the_last_player_was_removed(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        Puzzle::factory()->create(['puzzle_set_id' => $puzzleSet->id]);
        $session = $this->hostSession($puzzleSet);
        $player = $this->addPlayer($session);

        $this->asHost()
            ->delete(route('host.sessions.players.destroy', [$session, $player]))
            ->assertRedirect();

        $this->post(route('host.sessions.start', $session))
            ->assertSessionHasErrors([
                'start' => 'Er is nog niemand. Laat spelers meedoen met de code.',
            ]);

        $this->assertSame(SessionStatus::Waiting, $session->refresh()->status);
    }

    public function test_game_cannot_start_with_an_empty_puzzle_set(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session);

        $this->asHost()
            ->post(route('host.sessions.start', $session))
            ->assertSessionHasErrors([
                'start' => 'Deze puzzelset heeft nog geen puzzels. Kies een andere set.',
            ]);

        $this->assertSame(SessionStatus::Waiting, $session->refresh()->status);
    }

    public function test_host_can_remove_a_player_and_their_token_stops_working(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $session = $this->hostSession($puzzleSet);
        $player = app(ParticipationService::class)->join($session, 'Sam');

        $this->asHost()
            ->delete(route('host.sessions.players.destroy', [$session, $player]))
            ->assertRedirect();

        $this->assertNotNull($player->refresh()->removed_at);

        $this->get(route('play.wait'))->assertRedirect(route('join'));

        $this->asHost()
            ->get(route('host.sessions.show', $session))
            ->assertInertia(fn (Assert $page) => $page->has('players', 0));
    }

    public function test_host_can_remove_a_player_during_the_game(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $this->typeAPuzzle($puzzleSet);
        $session = $this->hostSession($puzzleSet);
        $player = $this->addPlayer($session);

        $this->asHost()->post(route('host.sessions.start', $session));
        $this->delete(route('host.sessions.players.destroy', [$session, $player]))
            ->assertRedirect();

        $this->assertNotNull($player->refresh()->removed_at);
        $this->assertSame(SessionStatus::Playing, $session->refresh()->status);
    }

    public function test_a_player_from_another_session_cannot_be_removed(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $session = $this->hostSession($puzzleSet);
        $otherSession = $this->hostSession($puzzleSet);
        $otherPlayer = $this->addPlayer($otherSession);

        $this->asHost()
            ->delete(route('host.sessions.players.destroy', [$session, $otherPlayer]))
            ->assertNotFound();

        $this->assertNull($otherPlayer->refresh()->removed_at);
    }

    public function test_player_cannot_join_after_the_host_started_the_game(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $this->typeAPuzzle($puzzleSet);
        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session);

        $this->asHost()->post(route('host.sessions.start', $session));

        $this->from(route('join'))
            ->post(route('join.store'), [
                'code' => $session->code,
                'name' => 'Te laat',
            ])
            ->assertSessionHasErrors([
                'code' => 'Dit spel is al begonnen. Je kunt niet meer meedoen.',
            ]);

        $this->assertDatabaseCount('players', 1);
    }

    public function test_type_a_audio_is_playable_by_the_host_only(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $this->typeAPuzzle($puzzleSet, withAudio: true);
        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session);

        $this->asHost()->post(route('host.sessions.start', $session));

        $this->asHost()
            ->get(route('host.sessions.show', $session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('session.currentPuzzle.type', 'A')
                ->where('session.audioUrl', route('host.sessions.audio', $session)));

        $audio = $this->get(route('host.sessions.audio', $session));

        $audio->assertOk();
        $this->assertStringContainsString('audio', (string) $audio->headers->get('content-type'));
    }

    public function test_audio_is_not_available_for_a_puzzle_without_audio(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $this->typeAPuzzle($puzzleSet);
        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session);

        $this->asHost()->post(route('host.sessions.start', $session));

        $this->asHost()
            ->get(route('host.sessions.audio', $session))
            ->assertNotFound();
    }

    public function test_seeded_guest_host_gets_the_fixed_puzzle_set(): void
    {
        $this->seed(PuzzleSeeder::class);

        $this->assertDatabaseCount('puzzle_sets', 1);
        $this->assertDatabaseCount('puzzles', 3);

        $puzzleSet = PuzzleSet::query()->sole();

        $this->get(route('host.sessions.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('puzzleSets', 1)
                ->where('puzzleSets.0.id', $puzzleSet->id)
                ->where('puzzleSets.0.puzzleCount', 3));

        $this->post(route('host.sessions.store'), [
            'puzzle_set_id' => $puzzleSet->id,
        ])->assertRedirect();

        $this->assertSame($puzzleSet->id, GameSession::query()->sole()->puzzle_set_id);
    }

    public function test_creating_sessions_is_rate_limited_with_a_dutch_message(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();

        for ($i = 0; $i < 10; $i++) {
            $this->post(route('host.sessions.store'), [
                'puzzle_set_id' => $puzzleSet->id,
            ])->assertRedirect();
        }

        $this->from(route('host.sessions.create'))
            ->post(route('host.sessions.store'), [
                'puzzle_set_id' => $puzzleSet->id,
            ])
            ->assertRedirect(route('host.sessions.create'))
            ->assertSessionHasErrors([
                'puzzle_set_id' => 'Je hebt te veel sessies achter elkaar gestart. Probeer het over een minuut opnieuw.',
            ]);

        $this->assertDatabaseCount('game_sessions', 10);
    }

    public function test_reloading_the_host_screen_keeps_the_same_session(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();

        $response = $this->post(route('host.sessions.store'), [
            'puzzle_set_id' => $puzzleSet->id,
        ]);

        $cookie = $response->getCookie(HostSessionService::COOKIE_NAME, true);
        $this->assertNotNull($cookie);

        $session = GameSession::query()->sole();

        $this->withCookie(HostSessionService::COOKIE_NAME, $cookie->getValue())
            ->get(route('host.sessions.show', $session))
            ->assertOk();

        $this->get(route('host.sessions.show', $session))->assertOk();

        $this->assertDatabaseCount('game_sessions', 1);
    }

    public function test_the_seeded_set_has_all_three_types_and_can_start(): void
    {
        $this->seed(PuzzleSeeder::class);

        $puzzleSet = PuzzleSet::query()->sole();

        $this->assertSame(
            [PuzzleType::A, PuzzleType::B, PuzzleType::C],
            $puzzleSet->puzzles()->orderBy('position')->pluck('type')->all(),
        );

        $third = $puzzleSet->puzzles()->where('position', 3)->sole();
        $this->assertSame(4, $third->fragments()->count());

        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session);

        $this->asHost()
            ->post(route('host.sessions.start', $session))
            ->assertSessionHasNoErrors();

        $this->assertSame(SessionStatus::Playing, $session->refresh()->status);
    }

    public function test_the_seeded_audio_fragments_match_their_instruments(): void
    {
        $this->seed(PuzzleSeeder::class);

        $puzzleSet = PuzzleSet::query()->sole();
        $audio = app(PuzzleAudioService::class);

        $typeA = $puzzleSet->puzzles()->where('position', 1)->sole();
        $this->assertSame('trompet.mp3', $typeA->audio_path);
        $this->assertNotNull($audio->pathFor($typeA));

        // De fragmentvolgorde wijkt bewust af van de instrumentvolgorde (AC-17).
        $expected = [
            1 => ['audio' => 'drum.mp3', 'instrument' => 'Drum'],
            2 => ['audio' => 'trompet.mp3', 'instrument' => 'Trompet'],
            3 => ['audio' => 'viool.mp3', 'instrument' => 'Viool'],
            4 => ['audio' => 'dwarsfluit.mp3', 'instrument' => 'Dwarsfluit'],
        ];

        $typeC = $puzzleSet->puzzles()->where('position', 3)->sole();
        $fragments = $typeC->fragments()->with('correctOption')->orderBy('position')->get();

        foreach ($fragments as $fragment) {
            $this->assertSame($expected[$fragment->position]['audio'], $fragment->audio_path);
            $this->assertSame($expected[$fragment->position]['instrument'], $fragment->correctOption->label);
            $this->assertNotNull($audio->pathForFragment($fragment));
        }
    }

    public function test_game_cannot_start_with_invalid_puzzle_data(): void
    {
        $puzzleSet = PuzzleSet::factory()->create();
        $puzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $puzzleSet->id,
            'type' => PuzzleType::B,
            'position' => 1,
        ]);

        // Een B-puzzel met één soortvak is geen geldige puzzel.
        PuzzleOption::factory()->correct()->create([
            'puzzle_id' => $puzzle->id,
            'position' => 1,
        ]);

        $session = $this->hostSession($puzzleSet);
        $this->addPlayer($session);

        $this->asHost()
            ->post(route('host.sessions.start', $session))
            ->assertSessionHasErrors([
                'start' => 'Deze puzzelset heeft een puzzel met ongeldige gegevens. Kies een andere set.',
            ]);

        $this->assertSame(SessionStatus::Waiting, $session->refresh()->status);
    }

    private function typeAPuzzle(
        PuzzleSet $puzzleSet,
        int $position = 1,
        bool $withAudio = false,
    ): Puzzle {
        $puzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $puzzleSet->id,
            'type' => PuzzleType::A,
            'position' => $position,
            'audio_path' => $withAudio ? 'placeholder-tone.wav' : null,
        ]);

        PuzzleOption::factory()->correct()->create([
            'puzzle_id' => $puzzle->id,
            'label' => 'Trompet',
            'position' => 1,
        ]);
        PuzzleOption::factory()->create([
            'puzzle_id' => $puzzle->id,
            'label' => 'Viool',
            'position' => 2,
        ]);

        return $puzzle;
    }

    private function hostSession(PuzzleSet $puzzleSet): GameSession
    {
        return GameSession::factory()->create([
            'puzzle_set_id' => $puzzleSet->id,
            'host_token_hash' => hash('sha256', self::HOST_TOKEN),
        ]);
    }

    private function addPlayer(GameSession $session, string $name = 'Sam'): Player
    {
        return Player::factory()->create([
            'game_session_id' => $session->id,
            'name' => $name,
            'name_key' => strtolower($name),
        ]);
    }

    private function asHost(): static
    {
        return $this->withCookie(HostSessionService::COOKIE_NAME, self::HOST_TOKEN);
    }
}
