<?php

namespace Tests\Feature;

use App\Enums\PuzzleType;
use App\Enums\SessionPhase;
use App\Enums\SessionStatus;
use App\Models\Attempt;
use App\Models\GameSession;
use App\Models\Player;
use App\Models\Puzzle;
use App\Models\PuzzleFragment;
use App\Models\PuzzleOption;
use App\Models\PuzzleSet;
use App\Services\HostSessionService;
use App\Services\ParticipationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TypeCTest extends TestCase
{
    use RefreshDatabase;

    private const HOST_TOKEN = 'test-host-token';

    private GameSession $session;

    private Puzzle $puzzle;

    /** @var array<int, PuzzleOption> */
    private array $options = [];

    /** @var array<int, PuzzleFragment> */
    private array $fragments = [];

    private Player $sam;

    private string $samToken;

    protected function setUp(): void
    {
        parent::setUp();

        $set = PuzzleSet::factory()->create();

        $this->puzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $set->id,
            'type' => PuzzleType::C,
            'question' => 'Sleep elk fragment naar het juiste instrument.',
            'position' => 1,
        ]);

        $labels = [
            1 => 'Trompet',
            2 => 'Viool',
            3 => 'Dwarsfluit',
            4 => 'Drum',
        ];

        foreach ($labels as $position => $label) {
            $this->options[$position] = PuzzleOption::factory()->create([
                'puzzle_id' => $this->puzzle->id,
                'label' => $label,
                'is_correct' => false,
                'position' => $position,
            ]);

            $this->fragments[$position] = PuzzleFragment::factory()->create([
                'puzzle_id' => $this->puzzle->id,
                'correct_option_id' => $this->options[$position]->id,
                'audio_path' => 'placeholder-tone.wav',
                'position' => $position,
            ]);
        }

        $this->session = GameSession::factory()->create([
            'code' => 'ABCDEF',
            'puzzle_set_id' => $set->id,
        ]);

        $this->sam = app(ParticipationService::class)->join($this->session, 'Sam');
        $this->samToken = session(ParticipationService::SESSION_KEY);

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

    public function test_player_sees_four_fragments_and_four_instruments_without_the_coupling(): void
    {
        $response = $this->get(route('play.show'));

        $response
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/puzzle')
                ->where('puzzle.type', 'C')
                ->has('puzzle.options', 4)
                ->where('puzzle.options.0.label', 'Trompet')
                ->where('puzzle.options.3.label', 'Drum')
                ->has('puzzle.fragments', 4)
                ->where('puzzle.fragments.0.position', 1)
                ->where('puzzle.fragments.0.audioUrl', route('play.fragments.audio', $this->fragments[1]))
                ->where('puzzle.fragments.3.position', 4)
                ->missing('puzzle.options.0.is_correct')
                ->missing('puzzle.fragments.0.correct_option_id')
                ->missing('puzzle.fragments.0.correctOptionId'));

        // De juiste koppeling en de beoordeling staan niet in de pagina.
        $response->assertDontSee('correct_option_id');
        $response->assertDontSee('is_correct');
    }

    public function test_a_player_can_listen_to_a_fragment_of_the_current_puzzle(): void
    {
        $response = $this->get(route('play.fragments.audio', $this->fragments[1]));

        $response->assertOk();
        $this->assertStringContainsString(
            'audio',
            (string) $response->headers->get('content-type'),
        );

        $this->flushSession();

        $this->get(route('play.fragments.audio', $this->fragments[1]))
            ->assertForbidden();
    }

    public function test_a_fragment_from_another_puzzle_is_not_available(): void
    {
        $otherPuzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $this->puzzle->puzzle_set_id,
            'type' => PuzzleType::C,
            'position' => 2,
        ]);
        $otherOption = PuzzleOption::factory()->create([
            'puzzle_id' => $otherPuzzle->id,
            'position' => 1,
        ]);
        $otherFragment = PuzzleFragment::factory()->create([
            'puzzle_id' => $otherPuzzle->id,
            'correct_option_id' => $otherOption->id,
            'audio_path' => 'placeholder-tone.wav',
            'position' => 1,
        ]);

        $this->get(route('play.fragments.audio', $otherFragment))
            ->assertNotFound();
    }

    public function test_four_correct_pairs_store_a_correct_attempt(): void
    {
        $this->post(route('play.answer'), [
            'answer' => ['pairs' => $this->correctPairs()],
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('play.wait'));

        $attempt = Attempt::query()->sole();

        $this->assertTrue($attempt->is_correct);
        $this->assertSame($this->correctPairs(), $attempt->answer['pairs']);
    }

    public function test_a_partly_correct_set_is_wrong(): void
    {
        $pairs = $this->correctPairs();
        [$pairs[0]['option_id'], $pairs[1]['option_id']] = [
            $pairs[1]['option_id'],
            $pairs[0]['option_id'],
        ];

        $this->post(route('play.answer'), [
            'answer' => ['pairs' => $pairs],
        ])->assertSessionHasNoErrors();

        $this->assertFalse(Attempt::query()->sole()->is_correct);
    }

    public function test_an_incomplete_pair_set_is_rejected(): void
    {
        $pairs = $this->correctPairs();
        array_pop($pairs);

        $this->post(route('play.answer'), [
            'answer' => ['pairs' => $pairs],
        ])->assertSessionHasErrors([
            'answer' => 'Koppel alle vier de fragmenten aan een instrument.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_the_same_instrument_cannot_receive_two_fragments(): void
    {
        $pairs = $this->correctPairs();
        $pairs[1]['option_id'] = $pairs[0]['option_id'];

        $this->post(route('play.answer'), [
            'answer' => ['pairs' => $pairs],
        ])->assertSessionHasErrors([
            'answer' => 'Elk fragment en elk instrument kan maar één keer.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_a_pair_with_an_instrument_from_another_puzzle_is_rejected(): void
    {
        $otherPuzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $this->puzzle->puzzle_set_id,
            'type' => PuzzleType::C,
            'position' => 2,
        ]);
        $foreignOption = PuzzleOption::factory()->create([
            'puzzle_id' => $otherPuzzle->id,
            'position' => 1,
        ]);

        $pairs = $this->correctPairs();
        $pairs[3]['option_id'] = $foreignOption->id;

        $this->post(route('play.answer'), [
            'answer' => ['pairs' => $pairs],
        ])->assertSessionHasErrors([
            'answer' => 'Kies een antwoord dat bij deze puzzel hoort.',
        ]);

        $this->assertDatabaseCount('attempts', 0);
    }

    public function test_the_waiting_screen_shows_the_four_chosen_couplings(): void
    {
        $this->post(route('play.answer'), [
            'answer' => ['pairs' => $this->correctPairs()],
        ])->assertSessionHasNoErrors();

        $this->get(route('play.wait'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/wait')
                ->where('chosenAnswer', null)
                ->has('chosenPairs', 4)
                ->where('chosenPairs.0.position', 1)
                ->where('chosenPairs.0.instrument', 'Trompet')
                ->where('chosenPairs.3.position', 4)
                ->where('chosenPairs.3.instrument', 'Drum'));
    }

    public function test_the_reveal_shows_the_four_correct_couplings_and_the_chosen_ones(): void
    {
        $this->post(route('play.answer'), [
            'answer' => ['pairs' => $this->correctPairs()],
        ])->assertSessionHasNoErrors();

        $this->session->update(['phase' => SessionPhase::Revealed]);

        $this->get(route('play.show'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/reveal')
                ->where('puzzle.type', 'C')
                ->where('puzzle.correctAnswer', null)
                ->has('puzzle.correctPairs', 4)
                ->where('puzzle.correctPairs.0.position', 1)
                ->where('puzzle.correctPairs.0.instrument', 'Trompet')
                ->where('puzzle.correctPairs.3.instrument', 'Drum')
                ->has('chosenPairs', 4)
                ->where('chosenPairs.0.instrument', 'Trompet')
                ->where('isCorrect', true));
    }

    public function test_a_c_puzzle_with_three_fragments_cannot_start(): void
    {
        $set = PuzzleSet::factory()->create();
        $puzzle = Puzzle::factory()->create([
            'puzzle_set_id' => $set->id,
            'type' => PuzzleType::C,
            'position' => 1,
        ]);

        for ($position = 1; $position <= 4; $position++) {
            $options[$position] = PuzzleOption::factory()->create([
                'puzzle_id' => $puzzle->id,
                'position' => $position,
            ]);
        }

        for ($position = 1; $position <= 3; $position++) {
            PuzzleFragment::factory()->create([
                'puzzle_id' => $puzzle->id,
                'correct_option_id' => $options[$position]->id,
                'audio_path' => 'placeholder-tone.wav',
                'position' => $position,
            ]);
        }

        $session = GameSession::factory()->create([
            'puzzle_set_id' => $set->id,
            'host_token_hash' => hash('sha256', self::HOST_TOKEN),
        ]);
        Player::factory()->create([
            'game_session_id' => $session->id,
            'name' => 'Sam',
            'name_key' => 'sam',
        ]);

        $this->withCookie(HostSessionService::COOKIE_NAME, self::HOST_TOKEN)
            ->post(route('host.sessions.start', $session))
            ->assertSessionHasErrors([
                'start' => 'Deze puzzelset heeft een puzzel met ongeldige gegevens. Kies een andere set.',
            ]);

        $this->assertSame(SessionStatus::Waiting, $session->refresh()->status);
    }

    public function test_a_guest_cannot_open_the_fragment_audio(): void
    {
        $this->flushSession();

        $this->get(route('play.fragments.audio', $this->fragments[1]))
            ->assertForbidden();
    }

    /**
     * @return list<array{fragment_id: int, option_id: int}>
     */
    private function correctPairs(): array
    {
        $pairs = [];

        foreach ([1, 2, 3, 4] as $position) {
            $pairs[] = [
                'fragment_id' => $this->fragments[$position]->id,
                'option_id' => $this->options[$position]->id,
            ];
        }

        return $pairs;
    }
}
