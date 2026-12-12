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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TypeBTest extends TestCase
{
    use RefreshDatabase;

    private GameSession $session;

    private Puzzle $puzzle;

    private PuzzleOption $correctOption;

    private PuzzleOption $wrongOption;

    protected function setUp(): void
    {
        parent::setUp();

        $set = PuzzleSet::factory()->create();

        $this->puzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $set->id,
            'type' => PuzzleType::B,
            'question' => 'Trompet',
            'position' => 1,
        ]);

        $this->correctOption = PuzzleOption::factory()->correct()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Blaasinstrument',
            'position' => 1,
        ]);
        $this->wrongOption = PuzzleOption::factory()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Strijkinstrument',
            'position' => 2,
        ]);
        PuzzleOption::factory()->create([
            'puzzle_id' => $this->puzzle->id,
            'label' => 'Slaginstrument',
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

        // Een tweede actieve speler houdt de sessie in de vraagfase.
        Player::factory()->create([
            'game_session_id' => $this->session->id,
            'name' => 'Kim',
            'name_key' => 'kim',
        ]);

        $this->session->update([
            'status' => SessionStatus::Playing,
            'phase' => SessionPhase::Question,
            'current_puzzle_id' => $this->puzzle->id,
            'started_at' => now(),
        ]);
    }

    public function test_player_sees_the_type_b_instrument_and_category_boxes_without_the_answer(): void
    {
        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/puzzle')
                ->where('puzzle.type', 'B')
                ->where('puzzle.question', 'Trompet')
                ->has('puzzle.options', 3)
                ->where('puzzle.options.0.label', 'Blaasinstrument')
                ->where('puzzle.options.1.label', 'Strijkinstrument')
                ->where('puzzle.options.2.label', 'Slaginstrument')
                ->missing('puzzle.options.0.is_correct')
                ->missing('puzzle.options.0.isCorrect')
                ->missing('puzzle.fragments')
                ->missing('puzzle.audioUrl'));
    }

    public function test_choosing_a_type_b_category_stores_one_attempt_and_shows_it_on_the_waiting_screen(): void
    {
        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->correctOption->id],
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('play.wait'));

        $attempt = Attempt::query()->sole();

        $this->assertSame(['option_id' => $this->correctOption->id], $attempt->answer);
        $this->assertTrue($attempt->is_correct);

        $this->get(route('play.wait'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/wait')
                ->where('status', 'playing')
                ->where('chosenAnswer', 'Blaasinstrument')
                ->where('chosenPairs', null));
    }

    public function test_a_wrong_type_b_category_is_stored_as_incorrect(): void
    {
        $this->post(route('play.answer'), [
            'answer' => ['option_id' => $this->wrongOption->id],
        ])->assertSessionHasNoErrors();

        $attempt = Attempt::query()->sole();

        $this->assertSame(['option_id' => $this->wrongOption->id], $attempt->answer);
        $this->assertFalse($attempt->is_correct);
    }

    public function test_a_type_b_answer_without_a_category_is_rejected(): void
    {
        $this->post(route('play.answer'), [
            'answer' => [],
        ])->assertSessionHasErrors([
            'answer' => 'Kies een antwoord.',
        ]);

        $this->post(route('play.answer'), [
            'answer' => ['option_id' => 'blaasinstrument'],
        ])->assertSessionHasErrors([
            'answer.option_id' => 'Kies een antwoord.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_a_type_c_payload_on_a_type_b_puzzle_is_rejected(): void
    {
        $this->post(route('play.answer'), [
            'answer' => [
                'pairs' => [
                    ['fragment_id' => 1, 'option_id' => 1],
                    ['fragment_id' => 2, 'option_id' => 2],
                    ['fragment_id' => 3, 'option_id' => 3],
                    ['fragment_id' => 4, 'option_id' => 4],
                ],
            ],
        ])->assertSessionHasErrors([
            'answer' => 'Kies een antwoord.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }
}
