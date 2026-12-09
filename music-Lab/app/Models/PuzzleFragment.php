<?php

namespace App\Models;

use Database\Factories\PuzzleFragmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $puzzle_id
 * @property string $audio_path
 * @property int $correct_option_id
 * @property int $position
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Puzzle $puzzle
 * @property-read PuzzleOption $correctOption
 */
#[Fillable(['audio_path', 'correct_option_id', 'position'])]
class PuzzleFragment extends Model
{
    /** @use HasFactory<PuzzleFragmentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Puzzle, $this>
     */
    public function puzzle(): BelongsTo
    {
        return $this->belongsTo(Puzzle::class);
    }

    /**
     * @return BelongsTo<PuzzleOption, $this>
     */
    public function correctOption(): BelongsTo
    {
        return $this->belongsTo(PuzzleOption::class, 'correct_option_id');
    }
}
