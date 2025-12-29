<?php

namespace App\Enums;

enum Subject: string
{
    case RELIGI = 'Pendidikan Agama dan Budi Pekerti';
    case PPKN = 'Pendidikan Pancasila dan Kewarganegaraan';
    case BAHASA = 'Bahasa Indonesia';
    case MATH = 'Matematika';
    case IPA = 'Ilmu Pengetahuan Alam(IPA)';
    case IPS = 'Ilmu Pengetahuan Sosial(IPS)';
    case SPORT = 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)';
    case ART = 'SENI BUDAYA DAN KETERAMPILAN';
    case ENGLISH = 'Bahasa Inggris';
    case COMPUTER = 'TIK / Komputer';
    case PRAKARYA = 'Prakarya';

    public static function getValues(): array
    {
        return array_map(fn($subject) => $subject->value, self::cases());
    }

    public function label(): string
    {
        return match($this) {
            self::RELIGI => 'Pendidikan Agama dan Budi Pekerti',
            self::PPKN => 'Pendidikan Pancasila dan Kewarganegaraan',
            self::BAHASA => 'Bahasa Indonesia',
            self::MATH => 'Matematika',
            self::IPA => 'Ilmu Pengetahuan Alam(IPA)',
            self::IPS => 'Ilmu Pengetahuan Sosial(IPS)',
            self::SPORT => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',
            self::ART => 'SENI BUDAYA DAN KETERAMPILAN',
            self::ENGLISH => 'Bahasa Inggris',
            self::COMPUTER => 'TIK / Komputer',
            self::PRAKARYA => 'Prakarya',
        };
    }
}