<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Loan extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'status' => \App\Enums\Status::class,
        'loaned_date' => 'date',
        'returned_date' => 'date',
    ];
}
