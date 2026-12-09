<?php

namespace App\Models;

use Database\Factories\PuzzleOptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $puzzle_id
 * @property string $label
 * @property string|null $image_path
 * @property bool $is_correct
 * @property int $position
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Puzzle $puzzle
 */
#[Fillable(['label', 'image_path', 'is_correct', 'position'])]
class PuzzleOption extends Model
{
    /** @use HasFactory<PuzzleOptionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Puzzle, $this>
     */
    public function puzzle(): BelongsTo
    {
        return $this->belongsTo(Puzzle::class);
    }
}
