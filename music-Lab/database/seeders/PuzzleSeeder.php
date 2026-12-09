<?php

namespace Database\Seeders;

use App\Enums\PuzzleType;
use App\Models\PuzzleSet;
use Illuminate\Database\Seeder;

class PuzzleSeeder extends Seeder
{
    /**
     * De vaste seed-set uit DEC-011.
     *
     * Dit is bewust een kleine, duidelijk gemarkeerde testset: één type
     * A-puzzel met een gegenereerde toon. De echte vragen, instrumenten en
     * audio vervangen dit later; er is in v1 geen puzzelbeheer (SPEC-010).
     */
    public function run(): void
    {
        $puzzleSet = PuzzleSet::query()->updateOrCreate(
            ['name' => 'Instrumenten (testset)'],
            ['description' => 'Tijdelijke testset met één geluidsvraag.'],
        );

        $puzzle = $puzzleSet->puzzles()->updateOrCreate(
            ['position' => 1],
            [
                'type' => PuzzleType::A,
                'question' => 'Welk instrument hoor je?',
                'audio_path' => 'placeholder-tone.wav',
                'image_path' => null,
            ],
        );

        $options = [
            1 => ['label' => 'Trompet', 'is_correct' => true],
            2 => ['label' => 'Viool', 'is_correct' => false],
            3 => ['label' => 'Dwarsfluit', 'is_correct' => false],
        ];

        foreach ($options as $position => $attributes) {
            $puzzle->options()->updateOrCreate(
                ['position' => $position],
                $attributes,
            );
        }
    }
}
