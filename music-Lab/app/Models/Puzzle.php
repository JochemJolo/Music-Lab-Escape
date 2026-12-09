<?php

namespace App\Models;

use App\Enums\PuzzleType;
use Database\Factories\PuzzleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $puzzle_set_id
 * @property PuzzleType $type
 * @property string $question
 * @property string|null $audio_path
 * @property string|null $image_path
 * @property int $position
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read PuzzleSet $puzzleSet
 */
#[Fillable(['type', 'question', 'audio_path', 'image_path', 'position'])]
class Puzzle extends Model
{
    /** @use HasFactory<PuzzleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => PuzzleType::class,
        ];
    }

    /**
     * @return BelongsTo<PuzzleSet, $this>
     */
    public function puzzleSet(): BelongsTo
    {
        return $this->belongsTo(PuzzleSet::class);
    }

    /**
     * @return HasMany<PuzzleOption, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(PuzzleOption::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @return HasMany<PuzzleFragment, $this>
     */
    public function fragments(): HasMany
    {
        return $this->hasMany(PuzzleFragment::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @return HasMany<Attempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }
}
