<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\HostPlayerController;
use App\Http\Controllers\HostPuzzleAudioController;
use App\Http\Controllers\HostSessionController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\PlayerFragmentAudioController;
use App\Http\Controllers\PuzzleController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\WaitingRoomController;
use App\Http\Middleware\EnsureHostSession;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::get('join', [JoinController::class, 'create'])->name('join');
Route::post('join', [JoinController::class, 'store'])
    // Ruim genoeg voor een klas achter hetzelfde school-IP, maar traag
    // genoeg om sessiecodes niet te kunnen uitproberen.
    ->middleware('throttle:120,1')
    ->name('join.store');

Route::get('play/wait', [WaitingRoomController::class, 'show'])->name('play.wait');

Route::get('play', [PuzzleController::class, 'show'])->name('play.show');
Route::post('play/answer', [AnswerController::class, 'store'])
    ->middleware('throttle:answers')
    ->name('play.answer');

// Alleen de fragmenten van de huidige type C-puzzel, voor de speler zelf
// (DEC-012). Type A-audio blijft via de hostroute lopen.
Route::get('play/fragments/{fragment}/audio', [PlayerFragmentAudioController::class, 'show'])
    ->name('play.fragments.audio');

Route::get('play/result', [ResultController::class, 'show'])->name('play.result');

// Hosten kan zonder account (DEC-013). De hostroutes zijn daarom niet achter
// de auth-middleware; elke sessieroute controleert de hostsleutel-cookie.
Route::get('host/sessions/create', [HostSessionController::class, 'create'])
    ->name('host.sessions.create');
Route::post('host/sessions', [HostSessionController::class, 'store'])
    ->middleware('throttle:host-sessions')
    ->name('host.sessions.store');

Route::middleware(EnsureHostSession::class)->group(function () {
    Route::get('host/sessions/{session}', [HostSessionController::class, 'show'])
        ->name('host.sessions.show');
    Route::post('host/sessions/{session}/start', [HostSessionController::class, 'start'])
        ->name('host.sessions.start');
    Route::post('host/sessions/{session}/reveal', [HostSessionController::class, 'reveal'])
        ->name('host.sessions.reveal');
    Route::post('host/sessions/{session}/next', [HostSessionController::class, 'next'])
        ->name('host.sessions.next');
    Route::get('host/sessions/{session}/audio', [HostPuzzleAudioController::class, 'show'])
        ->name('host.sessions.audio');
    Route::delete('host/sessions/{session}/players/{player}', [HostPlayerController::class, 'destroy'])
        ->name('host.sessions.players.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
