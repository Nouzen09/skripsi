<?php

namespace App\Enums;

enum Education: string
{
    case S1 = 'Sarjana (S1)';
    case S2 = 'Magister (S2)';
    case S3 = 'Doktor (S3)';
    case SMA = 'Sekolah Menengah Atas (SMA)';
    case SMK = 'Sekolah Menengah Kejuruan (SMK)';
    case SLTA = 'Sekolah Lanjutan Tingkat Atas (SLTA)';

     public static function getValues(): array
    {
        return array_map(fn($subject) => $subject->value, self::cases());
    }

    public function label(): string
    {
        return match($this) {
            self::S1 => 'Sarjana (S1)',
            self::S2 => 'Magister (S2)',
            self::S3 => 'Doktor (S3)',
            self::SMA => 'Sekolah Menengah Atas (SMA)',
            self::SMK => 'Sekolah Menengah Kejuruan (SMK)',
            self::SLTA => 'Sekolah Lanjutan Tingkat Atas (SLTA)',
        };
    }
}