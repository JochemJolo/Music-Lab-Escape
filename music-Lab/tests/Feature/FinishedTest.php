<?php

namespace Tests\Feature;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\Attempt;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleOption;
use App\Models\PuzzleSet;
use App\Services\HostSessionService;
use App\Services\ParticipationService;
use App\Services\PuzzleAnswerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FinishedTest extends TestCase
{
    use RefreshDatabase;

    private const HOST_TOKEN = 'test-host-token';

    private PuzzleSet $puzzleSet;

    private Puzzle $puzzle;

    private GameSession $session;

    private Player $player;

    private string $playerToken;

    private PuzzleOption $correctOption;

    protected function setUp(): void
    {
        parent::setUp();

        $this->puzzleSet = PuzzleSet::factory()->create();

        $this->puzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $this->puzzleSet->id,
            'type' => PuzzleType::A,
            'question' => 'Welk instrument hoor je?',
            'position' => 1,
        ]);

        $this->correctOption = PuzzleOption::factory()->correct()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Trompet',
            'position' => 1,
        ]);
        PuzzleOption::factory()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Viool',
            'position' => 2,
        ]);

        $this->session = GameSession::factory()->create([
            'puzzle_set_id' => $this->puzzleSet->id,
            'host_token_hash' => hash('sha256', self::HOST_TOKEN),
        ]);

        $this->player = app(ParticipationService::class)->join($this->session, 'Sam');
        $this->playerToken = session(ParticipationService::SESSION_KEY);
    }

    public function test_next_after_the_last_puzzle_finishes_the_session_for_player_and_host(): void
    {
        $this->finishSession();

        $session = $this->session->refresh();

        $this->assertSame(SessionStatus::Finished, $session->status);
        $this->assertNotNull($session->finished_at);

        $this->actAsPlayer($this->playerToken);

        $this->get(route('play.show'))->assertRedirect(route('play.result'));

        $this->get(route('play.result'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('finished')
                ->missing('score')
                ->missing('time')
                ->missing('attempts')
                ->missing('statistics')
                ->missing('correctAnswer'));

        $this->asHost()
            ->get(route('host.sessions.show', $session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('finished'));
    }

    public function test_reloading_the_end_screen_keeps_the_end_screen(): void
    {
        $this->finishSession();
        $this->actAsPlayer($this->playerToken);

        $this->get(route('play.result'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('finished'));

        $this->get(route('play.result'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('finished'));

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertInertia(fn (Assert $page) => $page->component('finished'));

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertInertia(fn (Assert $page) => $page->component('finished'));
    }

    public function test_answers_are_rejected_and_no_puzzle_can_be_opened_after_the_end(): void
    {
        $this->finishSession();

        $this->actAsPlayer($this->playerToken);

        $this->get(route('play.show'))->assertRedirect(route('play.result'));

        $this->from(route('play.result'))
            ->post(route('play.answer'), [
                'answer' => ['option_id' => $this->correctOption->id],
            ])
            ->assertSessionHasErrors([
                'answer' => 'Het spel is al klaar.',
            ]);

        $this->assertSame(1, Attempt::query()->count());
    }

    public function test_a_finished_session_cannot_be_started_again(): void
    {
        $this->finishSession();

        $this->asHost()
            ->post(route('host.sessions.start', $this->session))
            ->assertSessionHasErrors([
                'start' => 'Dit spel is al begonnen.',
            ]);

        $this->assertSame(SessionStatus::Finished, $this->session->refresh()->status);
    }

    public function test_next_after_the_end_changes_nothing(): void
    {
        $this->finishSession();

        $this->asHost()
            ->post(route('host.sessions.next', $this->session))
            ->assertRedirect();

        $session = $this->session->refresh();

        $this->assertSame(SessionStatus::Finished, $session->status);
        $this->assertSame($this->puzzle->id, $session->current_puzzle_id);
    }

    public function test_a_guest_cannot_open_the_end_screen(): void
    {
        $this->flushSession();

        $this->get(route('play.result'))->assertRedirect(route('join'));
    }

    private function finishSession(): void
    {
        $this->asHost()
            ->post(route('host.sessions.start', $this->session))
            ->assertRedirect();

        $this->assertSame(SessionStatus::Playing, $this->session->refresh()->status);

        // De enige speler antwoordt; daarmee gaat de sessie naar de onthulling.
        app(PuzzleAnswerService::class)->submit(
            $this->player,
            $this->puzzle,
            ['option_id' => $this->correctOption->id],
        );

        $this->assertSame(SessionPhase::Revealed, $this->session->refresh()->phase);

        $this->asHost()
            ->post(route('host.sessions.next', $this->session))
            ->assertRedirect(route('host.sessions.show', $this->session));
    }

    private function actAsPlayer(string $token): void
    {
        $this->withSession([ParticipationService::SESSION_KEY => $token]);
    }

    private function asHost(): static
    {
        return $this->withCookie(HostSessionService::COOKIE_NAME, self::HOST_TOKEN);
    }
}
