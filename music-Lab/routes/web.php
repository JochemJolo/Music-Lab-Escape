<?php

use App\Http\Controllers\JoinController;
use App\Http\Controllers\WaitingRoomController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::get('join', [JoinController::class, 'create'])->name('join');
Route::post('join', [JoinController::class, 'store'])
    // Ruim genoeg voor een klas achter hetzelfde school-IP, maar traag
    // genoeg om sessiecodes niet te kunnen uitproberen.
    ->middleware('throttle:120,1')
    ->name('join.store');

Route::get('play/wait', [WaitingRoomController::class, 'show'])->name('play.wait');

// Tijdelijke ingang tot SPEC-006; het echte sessiescherm volgt in die slice.
Route::inertia('host/sessions/create', 'host/create')->name('host.sessions.create');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
