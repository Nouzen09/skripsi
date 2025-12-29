<?php

namespace App\Enums;

enum DocumentType: string
{
    case KTP = 'KTP';
    case KK = 'KK';
    case IJAZAH = 'Ijazah';
    case SK_PENGANGKATAN = 'SK Pengangkatan';
    case SK_BUPATI = 'SK Bupati';
    case SK_KEMENDIKBUD = 'SK Kemendikbud';
    case SK_TUGAS_TAMBAHAN = 'SK Tugas Tambahan';
    case PAS_FOTO = 'Pas Foto';

    public static function getValues(): array
    {
        return array_map(fn($subject) => $subject->value, self::cases());
    }

    public function label(): string
    {
        return match($this) {
            self::KTP => 'KTP',
            self::KK => 'KK',
            self::IJAZAH => 'Ijazah',
            self::SK_PENGANGKATAN => 'SK Pengangkatan',
            self::SK_BUPATI => 'SK Bupati',
            self::SK_KEMENDIKBUD => 'SK Kemendikbud',
            self::SK_TUGAS_TAMBAHAN => 'SK Tugas Tambahan',
            self::PAS_FOTO => 'Pas Foto',
        };
    }
}