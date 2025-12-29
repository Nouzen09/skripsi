<?php

namespace App\Enums;

enum Degree: string
{
    case BACHELOR = 'Bachelor';
    case MASTER = 'Master';
    case PHD = 'PhD';

     public static function getValues(): array
    {
        return array_map(fn($subject) => $subject->value, self::cases());
    }

    public function label(): string
    {
        return match($this) {
            self::BACHELOR => 'Bachelor',
            self::MASTER => 'Master',
            self::PHD => 'PhD',
        };
    }
}