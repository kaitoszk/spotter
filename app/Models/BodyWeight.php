<?php

namespace App\Models;

use Database\Factories\BodyWeightFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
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

    /**
     * date cast だけだと「Y-m-d H:i:s」で保存されるため、日付だけで保存する。
     * （unique の判定が DB の種類によらず日付どうしの比較になるようにする）
     */
    protected function measuredOn(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value) => $this->asDate($value)->format('Y-m-d'),
        );
    }
}
