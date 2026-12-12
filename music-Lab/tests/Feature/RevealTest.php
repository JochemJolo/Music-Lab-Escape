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
use App\Services\GameFlowService;
use App\Services\HostSessionService;
use App\Services\ParticipationService;
use App\Services\PuzzleAnswerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RevealTest extends TestCase
{
    use RefreshDatabase;

    private const HOST_TOKEN = 'test-host-token';

    private PuzzleSet $puzzleSet;

    private Puzzle $firstPuzzle;

    private Puzzle $secondPuzzle;

    private GameSession $session;

    private Player $sam;

    private Player $kim;

    private string $samToken;

    private string $kimToken;

    private PuzzleOption $firstCorrect;

    private PuzzleOption $firstWrong;

    private PuzzleOption $secondCorrect;

    protected function setUp(): void
    {
        parent::setUp();

        $this->puzzleSet = PuzzleSet::factory()->create();

        $this->firstPuzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $this->puzzleSet->id,
            'type' => PuzzleType::A,
            'question' => 'Welk instrument hoor je?',
            'position' => 1,
        ]);

        $this->firstCorrect = PuzzleOption::factory()->correct()->create([
            'puzzle_id' => $this->firstPuzzle->id,
            'label' => 'Trompet',
            'position' => 1,
        ]);
        $this->firstWrong = PuzzleOption::factory()->create([
            'puzzle_id' => $this->firstPuzzle->id,
            'label' => 'Viool',
            'position' => 2,
        ]);

        $this->secondPuzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $this->puzzleSet->id,
            'type' => PuzzleType::A,
            'question' => 'Welk instrument hoor je nu?',
            'position' => 2,
        ]);
        $this->secondCorrect = PuzzleOption::factory()->correct()->create([
            'puzzle_id' => $this->secondPuzzle->id,
            'label' => 'Piano',
            'position' => 1,
        ]);
        PuzzleOption::factory()->create([
            'puzzle_id' => $this->secondPuzzle->id,
            'label' => 'Gitaar',
            'position' => 2,
        ]);

        $this->session = GameSession::factory()->create([
            'puzzle_set_id' => $this->puzzleSet->id,
            'host_token_hash' => hash('sha256', self::HOST_TOKEN),
        ]);

        // Beide spelers joinen terwijl de sessie nog wacht; hun tokens leven
        // alleen in de PHP-sessie, net als in de echte browser.
        $participation = app(ParticipationService::class);
        $this->sam = $participation->join($this->session, 'Sam');
        $this->samToken = session(ParticipationService::SESSION_KEY);

        $this->kim = $participation->join($this->session, 'Kim');
        $this->kimToken = session(ParticipationService::SESSION_KEY);
    }

    public function test_session_reveals_when_the_last_active_player_answers(): void
    {
        $this->startGame();

        $this->answer($this->sam, $this->firstCorrect);

        $this->assertSame(SessionPhase::Question, $this->session->refresh()->phase);
        $this->assertDatabaseCount('attempts', 1);

        $this->answer($this->kim, $this->firstWrong);

        $this->assertSame(SessionPhase::Revealed, $this->session->refresh()->phase);
        $this->assertDatabaseCount('attempts', 2);
    }

    public function test_the_reveal_and_next_transition_happen_only_once(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);
        $this->answer($this->kim, $this->firstWrong);

        $flow = app(GameFlowService::class);

        // Een tweede trigger (bijvoorbeeld een late race) verzet niets meer.
        $flow->reveal($this->session);
        $flow->revealIfComplete($this->session->refresh());

        $this->assertSame(SessionPhase::Revealed, $this->session->refresh()->phase);
        $this->assertSame($this->firstPuzzle->id, $this->session->current_puzzle_id);

        $this->asHost()->post(route('host.sessions.next', $this->session))->assertRedirect();

        $session = $this->session->refresh();
        $this->assertSame($this->secondPuzzle->id, $session->current_puzzle_id);
        $this->assertSame(SessionPhase::Question, $session->phase);

        // Dubbelklik op "Volgende" gaat niet twee puzzels verder.
        $this->asHost()->post(route('host.sessions.next', $this->session))->assertRedirect();

        $session = $this->session->refresh();
        $this->assertSame($this->secondPuzzle->id, $session->current_puzzle_id);
        $this->assertSame(SessionPhase::Question, $session->phase);
    }

    public function test_a_player_who_answered_sees_their_result_and_the_correct_answer(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);
        $this->forceReveal();

        $this->actAsPlayer($this->samToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/reveal')
                ->where('playerName', 'Sam')
                ->where('puzzle.question', 'Welk instrument hoor je?')
                ->where('puzzle.correctAnswer', 'Trompet')
                ->where('chosenAnswer', 'Trompet')
                ->where('isCorrect', true));
    }

    public function test_a_player_who_did_not_answer_sees_the_reveal_without_a_result(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);
        $this->forceReveal();

        $this->actAsPlayer($this->kimToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/reveal')
                ->where('playerName', 'Kim')
                ->where('puzzle.correctAnswer', 'Trompet')
                ->where('chosenAnswer', null)
                ->where('isCorrect', null));
    }

    public function test_a_wrong_answer_is_shown_as_wrong_in_the_reveal(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstWrong);
        $this->answer($this->kim, $this->firstCorrect);

        $this->actAsPlayer($this->samToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/reveal')
                ->where('chosenAnswer', 'Viool')
                ->where('isCorrect', false));
    }

    public function test_the_correct_answer_is_not_sent_during_the_question(): void
    {
        $this->startGame();

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('host/show')
                ->where('session.phase', 'question')
                ->where('session.correctAnswer', null)
                ->where('session.statistics', null));

        $this->actAsPlayer($this->samToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/puzzle')
                ->missing('puzzle.correctAnswer')
                ->missing('puzzle.options.0.is_correct'));
    }

    public function test_the_host_sees_the_class_statistics_in_the_reveal(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);
        $this->answer($this->kim, $this->firstWrong);

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('host/show')
                ->where('session.phase', 'revealed')
                ->where('session.correctAnswer', 'Trompet')
                ->where('session.statistics.correct', 1)
                ->where('session.statistics.active', 2)
                ->where('session.statistics.unanswered', 0)
                ->where('session.canForce', false));
    }

    public function test_unanswered_players_count_as_not_correct_and_removed_players_do_not_count(): void
    {
        $removed = Player::factory()->create([
            'game_session_id' => $this->session->id,
            'name' => 'Weg',
            'name_key' => 'weg',
        ]);

        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);

        $removed->update(['removed_at' => now()]);

        $this->forceReveal();

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('session.statistics.correct', 1)
                ->where('session.statistics.active', 2)
                ->where('session.statistics.unanswered', 1));
    }

    public function test_the_force_button_is_only_offered_while_not_everyone_has_answered(): void
    {
        $this->startGame();

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertInertia(fn (Assert $page) => $page->where('session.canForce', true));

        $this->answer($this->sam, $this->firstCorrect);
        $this->answer($this->kim, $this->firstWrong);

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertInertia(fn (Assert $page) => $page
                ->where('session.phase', 'revealed')
                ->where('session.canForce', false));
    }

    public function test_forcing_the_reveal_lets_a_player_without_an_attempt_see_the_answer(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);

        $this->assertSame(SessionPhase::Question, $this->session->refresh()->phase);

        $this->forceReveal();

        $this->assertSame(SessionPhase::Revealed, $this->session->refresh()->phase);
        $this->assertSame(1, Attempt::query()->count());

        $this->actAsPlayer($this->kimToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/reveal')
                ->where('chosenAnswer', null)
                ->where('isCorrect', null));
    }

    public function test_reloading_during_the_reveal_keeps_the_reveal(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);
        $this->forceReveal();

        $this->actAsPlayer($this->samToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('play/reveal'));

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('play/reveal'));
    }

    public function test_next_gives_every_player_the_new_puzzle(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);
        $this->answer($this->kim, $this->firstWrong);

        $this->asHost()->post(route('host.sessions.next', $this->session))->assertRedirect();

        $this->actAsPlayer($this->samToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/puzzle')
                ->where('puzzle.question', 'Welk instrument hoor je nu?')
                ->has('puzzle.options', 2));

        $this->actAsPlayer($this->kimToken);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/puzzle')
                ->where('puzzle.question', 'Welk instrument hoor je nu?'));
    }

    public function test_a_player_on_the_next_puzzle_cannot_answer_the_previous_one(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);
        $this->answer($this->kim, $this->firstWrong);

        $this->asHost()->post(route('host.sessions.next', $this->session))->assertRedirect();

        $this->actAsPlayer($this->samToken);

        $this->from(route('play.show'))
            ->post(route('play.answer'), [
                'answer' => ['option_id' => $this->firstCorrect->id],
            ])
            ->assertSessionHasErrors([
                'answer' => 'Kies een antwoord dat bij deze puzzel hoort.',
            ]);

        $this->assertSame(
            0,
            Attempt::query()
                ->where('player_id', $this->sam->id)
                ->where('puzzle_id', $this->secondPuzzle->id)
                ->count(),
        );
    }

    public function test_removing_the_last_unanswered_player_triggers_the_reveal(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);

        $this->assertSame(SessionPhase::Question, $this->session->refresh()->phase);

        $this->asHost()
            ->delete(route('host.sessions.players.destroy', [$this->session, $this->kim]))
            ->assertRedirect();

        $this->assertSame(SessionPhase::Revealed, $this->session->refresh()->phase);
    }

    public function test_statistics_are_not_shown_before_the_reveal(): void
    {
        $this->startGame();
        $this->answer($this->sam, $this->firstCorrect);

        $this->asHost()
            ->get(route('host.sessions.show', $this->session))
            ->assertInertia(fn (Assert $page) => $page
                ->where('session.phase', 'question')
                ->where('session.statistics', null)
                ->where('session.canForce', true));
    }

    private function startGame(): void
    {
        $this->asHost()
            ->post(route('host.sessions.start', $this->session))
            ->assertRedirect();

        $this->session->refresh();

        $this->assertSame(SessionStatus::Playing, $this->session->status);
        $this->assertSame(SessionPhase::Question, $this->session->phase);
    }

    private function forceReveal(): void
    {
        $this->asHost()
            ->post(route('host.sessions.reveal', $this->session))
            ->assertRedirect();
    }

    private function answer(Player $player, PuzzleOption $option): void
    {
        app(PuzzleAnswerService::class)->submit(
            $player,
            $player->session->currentPuzzle,
            ['option_id' => $option->id],
        );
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
