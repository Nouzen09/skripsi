<?php

namespace App\Enums;

enum GradeLevel: string
{
    case SD = 'Sekolah Dasar (SD)';
    case SMP = 'Sekolah Menengah Pertama (SMP)';
    case SMA = 'Sekolah Menengah Atas (SMA)';
    case SMK = 'Sekolah Menengah Kejuruan (SMK)';

    public static function getValues(): array
    {
        return array_map(fn($subject) => $subject->value, self::cases());
    }

    public function label(): string
    {
        return match($this) {
            self::SD => 'Sekolah Dasar (SD)',
            self::SMP => 'Sekolah Menengah Pertama (SMP)',
            self::SMA => 'Sekolah Menengah Atas (SMA)',
            self::SMK => 'Sekolah Menengah Kejuruan (SMK)',
        };
    }
}