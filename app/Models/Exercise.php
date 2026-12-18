<?php

namespace App\Models;

use App\Enums\BodyPart;
use Database\Factories\ExerciseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
