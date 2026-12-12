<?php

namespace Tests\Feature;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Exceptions\AnswerNotAllowedException;
use App\Models\Attempt;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleOption;
use App\Models\PuzzleSet;
use App\Services\PuzzleAnswerService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PlayPuzzleTest extends TestCase
{
    use RefreshDatabase;

    private GameSession $session;

    private Puzzle $puzzle;

    private Player $player;

    private PuzzleOption $correctOption;

    private PuzzleOption $wrongOption;

    private PuzzleOption $thirdOption;

    protected function setUp(): void
    {
        parent::setUp();

        $set = PuzzleSet::factory()->create();

        $this->puzzle = Puzzle::factory()
            ->withAudio('placeholder-tone.wav')
            ->create([
                'puzzle_set_id' => $set->id,
                'type' => PuzzleType::A,
                'position' => 1,
            ]);

        $this->correctOption = PuzzleOption::factory()->correct()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Trompet',
            'position' => 1,
        ]);

        $this->wrongOption = PuzzleOption::factory()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Viool',
            'position' => 2,
        ]);

        $this->thirdOption = PuzzleOption::factory()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Dwarsfluit',
            'position' => 3,
        ]);

        $this->session = GameSession::factory()->create([
            'code' => 'ABCDEF',
            'puzzle_set_id' => $set->id,
        ]);

        $this->post(route('join.store'), [
            'code' => 'ABCDEF',
            'name' => 'Sam',
        ])->assertRedirect(route('play.wait'));

        $this->player = Player::query()->sole();

        // Een tweede actieve speler houdt de sessie in de vraagfase nadat Sam
        // antwoordt; de automatische onthulling is getest in RevealTest.
        Player::factory()->create([
            'game_session_id' => $this->session->id,
            'name' => 'Kim',
            'name_key' => 'kim',
        ]);
    }

    public function test_player_in_a_waiting_session_is_sent_to_the_waiting_room(): void
    {
        $this->get(route('play.show'))->assertRedirect(route('play.wait'));
    }

    public function test_player_sees_only_the_current_type_a_puzzle_without_the_answer_or_audio(): void
    {
        $this->startGame();

        $response = $this->get(route('play.show'));

        $response
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/puzzle')
                ->where('sessionCode', 'ABCDEF')
                ->where('puzzle.type', 'A')
                ->where('puzzle.question', 'Welk instrument hoor je?')
                ->has('puzzle.options', 3)
                ->where('puzzle.options.0.label', 'Trompet')
                ->where('puzzle.options.1.label', 'Viool')
                ->where('puzzle.options.2.label', 'Dwarsfluit')
                ->missing('puzzle.options.0.is_correct')
                ->missing('puzzle.options.0.isCorrect')
                ->missing('puzzle.audio_path')
                ->missing('puzzle.audioUrl')
                ->missing('audioUrl'));

        // Het juiste antwoord en het audiobestand staan niet in de pagina.
        $response->assertDontSee('placeholder-tone');
        $response->assertDontSee('is_correct');
    }

    public function test_clicking_a_type_a_option_stores_one_attempt_and_shows_the_waiting_screen(): void
    {
        $this->startGame();

        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('play.wait'));

        $attempt = Attempt::query()->sole();

        $this->assertSame($this->player->id, $attempt->player_id);
        $this->assertSame($this->puzzle->id, $attempt->puzzle_id);
        $this->assertTrue($attempt->is_correct);
        $this->assertSame(['option_id' => $this->correctOption->id], $attempt->answer);

        $this->get(route('play.wait'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/wait')
                ->where('status', 'playing')
                ->where('chosenAnswer', 'Trompet'));

        // Herladen van het spelersscherm brengt de speler terug naar wachten.
        $this->get(route('play.show'))->assertRedirect(route('play.wait'));
    }

    public function test_a_player_can_submit_only_one_attempt_per_puzzle(): void
    {
        $this->startGame();

        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])->assertRedirect(route('play.wait'));

        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->wrongOption->id],
        ])->assertSessionHasErrors([
            'answer' => 'Je hebt al antwoord gegeven.',
        ]);

        $attempt = Attempt::query()->sole();

        $this->assertSame(['option_id' => $this->correctOption->id], $attempt->answer);
        $this->assertTrue($attempt->is_correct);
    }

    public function test_an_option_from_another_puzzle_is_rejected(): void
    {
        $this->startGame();

        $otherPuzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $this->puzzle->puzzle_set_id,
            'position' => 2,
        ]);
        $otherOption = PuzzleOption::factory()->create([
            'puzzle_id' => $otherPuzzle->id,
        ]);

        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $otherOption->id],
        ])->assertSessionHasErrors([
            'answer' => 'Kies een antwoord dat bij deze puzzel hoort.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_an_answer_for_a_puzzle_that_is_not_current_is_rejected(): void
    {
        $this->startGame();

        $otherPuzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $this->puzzle->puzzle_set_id,
            'position' => 2,
        ]);

        $this->expectException(AnswerNotAllowedException::class);
        $this->expectExceptionMessage('Dit is niet de puzzel van nu.');

        app(PuzzleAnswerService::class)->submit(
            $this->player,
            $otherPuzzle,
            ['option_id' => $this->correctOption->id],
        );
    }

    public function test_an_answer_after_the_reveal_is_rejected(): void
    {
        $this->startGame();

        $this->session->update(['phase' => SessionPhase::Revealed]);

        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])->assertSessionHasErrors([
            'answer' => 'De onthulling is al begonnen. Je kunt niet meer antwoorden.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_an_answer_before_the_start_is_rejected(): void
    {
        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])->assertSessionHasErrors([
            'answer' => 'Het spel is nog niet begonnen.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_an_answer_in_a_finished_session_is_rejected(): void
    {
        $this->startGame();
        $this->session->update(['status' => SessionStatus::Finished, 'finished_at' => now()]);

        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])->assertSessionHasErrors([
            'answer' => 'Het spel is al klaar.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_a_guest_cannot_open_the_puzzle_or_submit_an_answer(): void
    {
        // Een nieuwe browsersessie zonder deelname-token.
        $this->flushSession();

        $this->get(route('play.show'))->assertRedirect(route('join'));
        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])->assertForbidden();

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_a_removed_player_cannot_submit_an_answer(): void
    {
        $this->startGame();

        $this->player->update(['removed_at' => now()]);

        $this->get(route('play.show'))->assertRedirect(route('join'));
        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])->assertForbidden();

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_an_incomplete_answer_payload_is_rejected(): void
    {
        $this->startGame();

        $this->post(route('play.answer'), [])
            ->assertSessionHasErrors([
                'answer' => 'Kies een antwoord.',
            ]);

        $this->post(route('play.answer'), ['answer' => ['option_id' => 'trompet']])
            ->assertSessionHasErrors([
                'answer.option_id' => 'Kies een antwoord.',
            ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_the_waiting_room_sends_a_player_without_an_attempt_to_the_puzzle(): void
    {
        $this->startGame();

        $this->get(route('play.wait'))->assertRedirect(route('play.show'));
    }

    public function test_the_database_rejects_a_second_attempt_for_the_same_puzzle(): void
    {
        $this->startGame();

        Attempt::factory()->create([
            'player_id' => $this->player->id,
            'puzzle_id' => $this->puzzle->id,
        ]);

        $this->expectException(UniqueConstraintViolationException::class);

        Attempt::factory()->create([
            'player_id' => $this->player->id,
            'puzzle_id' => $this->puzzle->id,
        ]);
    }

    private function startGame(): void
    {
        $this->session->update([
            'status' => SessionStatus::Playing,
            'phase' => SessionPhase::Question,
            'current_puzzle_id' => $this->puzzle->id,
            'started_at' => now(),
        ]);
    }
}
