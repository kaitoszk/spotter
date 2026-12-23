<?php

namespace App\Models;

use Database\Factories\WorkoutFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workout extends Model
{
    /** @use HasFactory<WorkoutFactory> */
    use HasFactory;

    protected $fillable = [
        'performed_on',
        'memo',
    ];

    protected function casts(): array
    {
        return [
            'performed_on' => 'date',
        ];
    }

    /**
     * date cast だけだと「Y-m-d H:i:s」で保存されるため、日付だけで保存する。
     */
    protected function performedOn(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value) => $this->asDate($value)->format('Y-m-d'),
        );
    }

    /**
     * @return HasMany<WorkoutSet, $this>
     */
    public function sets(): HasMany
    {
        return $this->hasMany(WorkoutSet::class)->orderBy('id');
    }
}
