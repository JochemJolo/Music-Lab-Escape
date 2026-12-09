<?php

namespace App\Models;

use Database\Factories\PuzzleSetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'description'])]
class PuzzleSet extends Model
{
    /** @use HasFactory<PuzzleSetFactory> */
    use HasFactory;

    /**
     * @return HasMany<Puzzle, $this>
     */
    public function puzzles(): HasMany
    {
        return $this->hasMany(Puzzle::class)->orderBy('position')->orderBy('id');
    }
}
