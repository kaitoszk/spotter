<?php

namespace App\Models;

use Database\Factories\BodyWeightFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BodyWeight extends Model
{
    /** @use HasFactory<BodyWeightFactory> */
    use HasFactory;

    protected $fillable = [
        'measured_on',
        'weight_kg',
    ];

    protected function casts(): array
    {
        return [
            'measured_on' => 'date',
            'weight_kg' => 'decimal:1',
        ];
    }
}
