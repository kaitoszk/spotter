<?php

namespace App\Models;

use App\Enums\BodyPart;
use Database\Factories\ExerciseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    /** @use HasFactory<ExerciseFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'body_part',
    ];

    protected function casts(): array
    {
        return [
            'body_part' => BodyPart::class,
        ];
    }

    /**
     * @return HasMany<WorkoutSet, $this>
     */
    public function workoutSets(): HasMany
    {
        return $this->hasMany(WorkoutSet::class);
    }
}
