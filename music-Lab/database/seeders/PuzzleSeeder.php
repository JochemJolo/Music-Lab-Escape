<?php

namespace Database\Seeders;

use App\Enums\PuzzleType;
use App\Models\Puzzle;
use App\Models\PuzzleSet;
use Illuminate\Database\Seeder;

class PuzzleSeeder extends Seeder
{
    /**
     * De vaste seed-set uit DEC-011.
     *
     * Dit is bewust een kleine, duidelijk gemarkeerde testset: van elk
     * puzzeltype één vraag met gegenereerde audio. De echte vragen,
     * instrumenten en audio vervangen dit later; er is in v1 geen
     * puzzelbeheer (SPEC-010).
     */
    public function run(): void
    {
        $puzzleSet = PuzzleSet::query()->updateOrCreate(
            ['name' => 'Instrumenten (testset)'],
            ['description' => 'Tijdelijke testset met een vraag van elk type.'],
        );

        $this->seedTypeA($puzzleSet);
        $this->seedTypeB($puzzleSet);
        $this->seedTypeC($puzzleSet);
    }

    private function seedTypeA(PuzzleSet $puzzleSet): void
    {
        $puzzle = $puzzleSet->puzzles()->updateOrCreate(
            ['position' => 1],
            [
                'type' => PuzzleType::A,
                'question' => 'Welk instrument hoor je?',
                'audio_path' => 'trompet.mp3',
                'image_path' => null,
            ],
        );

        $this->seedOptions($puzzle, [
            1 => ['label' => 'Trompet', 'is_correct' => true],
            2 => ['label' => 'Viool', 'is_correct' => false],
            3 => ['label' => 'Dwarsfluit', 'is_correct' => false],
        ]);
    }

    private function seedTypeB(PuzzleSet $puzzleSet): void
    {
        // Bij type B is `question` de instrumentnaam die de speler ziet; de
        // opties zijn de soortvakken. Echte content kan later een afbeelding
        // via `image_path` tonen.
        $puzzle = $puzzleSet->puzzles()->updateOrCreate(
            ['position' => 2],
            [
                'type' => PuzzleType::B,
                'question' => 'Trompet',
                'audio_path' => null,
                'image_path' => null,
            ],
        );

        $this->seedOptions($puzzle, [
            1 => ['label' => 'Strijkinstrument', 'is_correct' => false],
            2 => ['label' => 'Blaasinstrument', 'is_correct' => true],
            3 => ['label' => 'Slaginstrument', 'is_correct' => false],
        ]);
    }

    private function seedTypeC(PuzzleSet $puzzleSet): void
    {
        $puzzle = $puzzleSet->puzzles()->updateOrCreate(
            ['position' => 3],
            [
                'type' => PuzzleType::C,
                'question' => 'Sleep elk fragment naar het juiste instrument.',
                'audio_path' => null,
                'image_path' => null,
            ],
        );

        $optionIds = $this->seedOptions($puzzle, [
            1 => ['label' => 'Trompet', 'is_correct' => false],
            2 => ['label' => 'Viool', 'is_correct' => false],
            3 => ['label' => 'Dwarsfluit', 'is_correct' => false],
            4 => ['label' => 'Drum', 'is_correct' => false],
        ]);

        // Vier echte instrumentfragmenten. De fragmentvolgorde wijkt bewust
        // af van de volgorde van de instrumenten, zodat de volgorde het
        // antwoord niet verraadt (SPEC-002 AC-17).
        $fragments = [
            1 => ['audio' => 'drum.mp3', 'option' => 4],
            2 => ['audio' => 'trompet.mp3', 'option' => 1],
            3 => ['audio' => 'viool.mp3', 'option' => 2],
            4 => ['audio' => 'dwarsfluit.mp3', 'option' => 3],
        ];

        foreach ($fragments as $position => $fragment) {
            $puzzle->fragments()->updateOrCreate(
                ['position' => $position],
                [
                    'audio_path' => $fragment['audio'],
                    'correct_option_id' => $optionIds[$fragment['option']],
                ],
            );
        }
    }

    /**
     * @param  array<int, array{label: string, is_correct: bool}>  $options
     * @return array<int, int> De optie-id per positie.
     */
    private function seedOptions(Puzzle $puzzle, array $options): array
    {
        $ids = [];

        foreach ($options as $position => $attributes) {
            $option = $puzzle->options()->updateOrCreate(
                ['position' => $position],
                $attributes,
            );

            $ids[$position] = $option->id;
        }

        return $ids;
    }
}
