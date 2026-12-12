<?php

namespace App\Services;

use App\Enums\PuzzleType;
use App\Models\Puzzle;
use App\Models\PuzzleFragment;

class PuzzleAudioService
{
    /**
     * Het absolute pad naar de audio van een type A-puzzel, of null.
     */
    public function pathFor(Puzzle $puzzle): ?string
    {
        if ($puzzle->type !== PuzzleType::A) {
            return null;
        }

        return $this->resolve($puzzle->audio_path);
    }

    /**
     * Het absolute pad naar het audiobestand van een type C-fragment, of null.
     */
    public function pathForFragment(PuzzleFragment $fragment): ?string
    {
        return $this->resolve($fragment->audio_path);
    }

    /**
     * Paden komen uit de seed en zijn relatief aan resources/audio. De
     * realpath-controle voorkomt dat een pad buiten die map uitkomt.
     */
    private function resolve(?string $relativePath): ?string
    {
        if (! is_string($relativePath) || $relativePath === '') {
            return null;
        }

        $base = realpath(resource_path('audio'));

        if ($base === false) {
            return null;
        }

        $path = realpath(resource_path('audio/'.$relativePath));

        if ($path === false || ! str_starts_with($path, $base.DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $path;
    }
}
