<?php

namespace App\Services;

use App\Enums\PuzzleType;
use App\Models\Puzzle;

class PuzzleAudioService
{
    /**
     * Het absolute pad naar de audio van een type A-puzzel, of null.
     *
     * Paden komen uit de seed en zijn relatief aan resources/audio. De
     * realpath-controle voorkomt dat een pad buiten die map uitkomt.
     */
    public function pathFor(Puzzle $puzzle): ?string
    {
        if ($puzzle->type !== PuzzleType::A) {
            return null;
        }

        if (! is_string($puzzle->audio_path) || $puzzle->audio_path === '') {
            return null;
        }

        $base = realpath(resource_path('audio'));

        if ($base === false) {
            return null;
        }

        $path = realpath(resource_path('audio/'.$puzzle->audio_path));

        if ($path === false || ! str_starts_with($path, $base.DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $path;
    }
}
