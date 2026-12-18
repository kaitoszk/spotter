<?php

namespace App\Enums;

enum BodyPart: string
{
    case Chest = 'chest';
    case Back = 'back';
    case Legs = 'legs';
    case Shoulders = 'shoulders';
    case Arms = 'arms';
    case Abs = 'abs';

    public function label(): string
    {
        return match ($this) {
            self::Chest => '胸',
            self::Back => '背中',
            self::Legs => '脚',
            self::Shoulders => '肩',
            self::Arms => '腕',
            self::Abs => '腹',
        };
    }
}
