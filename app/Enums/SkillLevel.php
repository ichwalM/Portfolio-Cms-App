<?php

namespace App\Enums;

enum SkillLevel: string
{
    case Expert = 'expert';
    case Intermediate = 'intermediate';
    case Beginner = 'beginner';

    public function legacyProficiency(): int
    {
        return match ($this) {
            self::Expert => 90,
            self::Intermediate => 50,
            self::Beginner => 0,
        };
    }
}
