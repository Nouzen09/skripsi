<?php

namespace App\DTO;

use App\Enums\DirectionLetter;
use App\Enums\Education;
use App\Enums\Subject;
use App\Models\Classification;
use App\Models\LetterType;
use Carbon\Carbon;
use Directory;
use Illuminate\Http\UploadedFile;

class TeacherDTO
{
    public function __construct(
        public string $name,
        public string $nip,
        public Subject $subject,
        public Education $lastEducation,
        public Carbon $birthdate,
        public string $gender,
        public ?string $address,
        public ?bool $isActive = null,
    ) {
        // 
    }
}
