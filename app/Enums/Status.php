<?php

namespace App\Enums;

enum Status: string
{
    case AVAILABLE = 'available';
    case LOANED = 'loaned';
    case RESERVED = 'reserved';
    case LOST = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Tersedia',
            self::LOANED => 'Dipinjam',
            self::RESERVED => 'Dipesan',
            self::LOST => 'Hilang',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::AVAILABLE => 'bg-success',
            self::LOANED => 'bg-warning',
            self::RESERVED => 'bg-primary',
            self::LOST => 'bg-danger',
        };
    }
}