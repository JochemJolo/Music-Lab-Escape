<?php

namespace Tests\Feature;

use App\Models\GameSession;
use App\Models\Player;
use App\Services\ParticipationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class JoinSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_start_screen_is_shown_to_visitors(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('welcome'));
    }

    public function test_join_screen_is_shown(): void
    {
        $this->get(route('join'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('join'));
    }

    public function test_unknown_session_code_is_rejected_without_creating_a_player(): void
    {
        $response = $this
            ->from(route('join'))
            ->post(route('join.store'), [
                'code' => 'ZZZZZZ',
                'name' => 'Sam',
            ]);

        $response
            ->assertRedirect(route('join'))
            ->assertSessionHasErrors([
                'code' => 'Deze code bestaat niet. Kijk goed en probeer het opnieuw.',
            ]);

        $this->assertDatabaseCount('players', 0);
    }

    public function test_joining_a_started_session_is_rejected(): void
    {
        $session = GameSession::factory()->playing()->create();

        $response = $this
            ->from(route('join'))
            ->post(route('join.store'), [
                'code' => $session->code,
                'name' => 'Sam',
            ]);

        $response->assertSessionHasErrors([
            'code' => 'Dit spel is al begonnen. Je kunt niet meer meedoen.',
        ]);

        $this->assertDatabaseCount('players', 0);
    }

    public function test_joining_a_finished_session_is_rejected(): void
    {
        $session = GameSession::factory()->finished()->create();

        $response = $this
            ->from(route('join'))
            ->post(route('join.store'), [
                'code' => $session->code,
                'name' => 'Sam',
            ]);

        $response->assertSessionHasErrors('code');
        $this->assertDatabaseCount('players', 0);
    }

    public function test_empty_name_is_rejected(): void
    {
        $session = GameSession::factory()->create();

        $response = $this
            ->from(route('join'))
            ->post(route('join.store'), [
                'code' => $session->code,
                'name' => '   ',
            ]);

        $response->assertSessionHasErrors([
            'name' => 'Vul je naam in.',
        ]);

        $this->assertDatabaseCount('players', 0);
    }

    public function test_too_long_name_is_rejected(): void
    {
        $session = GameSession::factory()->create();

        $response = $this
            ->from(route('join'))
            ->post(route('join.store'), [
                'code' => $session->code,
                'name' => str_repeat('a', 21),
            ]);

        $response->assertSessionHasErrors([
            'name' => 'Je naam mag hoogstens 20 letters lang zijn.',
        ]);

        $this->assertDatabaseCount('players', 0);
    }

    public function test_name_that_is_already_used_in_the_session_is_rejected(): void
    {
        $session = GameSession::factory()->create();

        Player::factory()->create([
            'game_session_id' => $session->id,
            'name' => 'Anna',
            'name_key' => 'anna',
        ]);

        $response = $this
            ->from(route('join'))
            ->post(route('join.store'), [
                'code' => $session->code,
                'name' => 'Anna',
            ]);

        $response->assertSessionHasErrors([
            'name' => 'De naam Anna is al in gebruik. Kies een andere naam.',
        ]);

        $this->assertDatabaseCount('players', 1);
    }

    public function test_name_uniqueness_ignores_capital_letters(): void
    {
        $session = GameSession::factory()->create();

        Player::factory()->create([
            'game_session_id' => $session->id,
            'name' => 'Anna',
            'name_key' => 'anna',
        ]);

        $response = $this
            ->from(route('join'))
            ->post(route('join.store'), [
                'code' => $session->code,
                'name' => 'anna',
            ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('players', 1);
    }

    public function test_valid_code_and_name_create_exactly_one_player_with_a_token(): void
    {
        $session = GameSession::factory()->create(['code' => 'ABCDEF']);

        $response = $this->post(route('join.store'), [
            'code' => ' abcdef ',
            'name' => '  Sam  ',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('play.wait'));

        $this->assertDatabaseCount('players', 1);

        $player = Player::query()->sole();

        $this->assertSame($session->id, $player->game_session_id);
        $this->assertSame('Sam', $player->name);
        $this->assertSame('sam', $player->name_key);
        $this->assertSame(64, strlen($player->token_hash));

        // Het token zelf staat in de PHP-sessie; de database bewaart de hash.
        $token = session(ParticipationService::SESSION_KEY);

        $this->assertIsString($token);
        $this->assertSame(hash('sha256', $token), $player->token_hash);
    }

    public function test_waiting_room_shows_the_chosen_name_and_session_code(): void
    {
        GameSession::factory()->create(['code' => 'ABCDEF']);

        $this->post(route('join.store'), [
            'code' => 'ABCDEF',
            'name' => 'Sam',
        ]);

        $this->get(route('play.wait'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('play/wait')
                ->where('playerName', 'Sam')
                ->where('sessionCode', 'ABCDEF'));
    }

    public function test_reloading_the_waiting_room_keeps_the_same_player(): void
    {
        GameSession::factory()->create(['code' => 'ABCDEF']);

        $this->post(route('join.store'), [
            'code' => 'ABCDEF',
            'name' => 'Sam',
        ]);

        $this->get(route('play.wait'))->assertOk();
        $this->get(route('play.wait'))->assertOk();

        $this->assertDatabaseCount('players', 1);
    }

    public function test_waiting_room_redirects_when_the_browser_has_no_participation(): void
    {
        $this->get(route('play.wait'))->assertRedirect(route('join'));
    }

    public function test_removed_player_can_no_longer_open_the_waiting_room(): void
    {
        GameSession::factory()->create(['code' => 'ABCDEF']);

        $this->post(route('join.store'), [
            'code' => 'ABCDEF',
            'name' => 'Sam',
        ]);

        Player::query()->sole()->update(['removed_at' => now()]);

        $this->get(route('play.wait'))->assertRedirect(route('join'));
    }
}
