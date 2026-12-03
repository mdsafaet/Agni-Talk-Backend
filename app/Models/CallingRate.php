<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallingRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'country',
        'prefix',
        'rate_per_minute',
        'pulse',
    ];

    protected function casts(): array
    {
        return [
            'rate_per_minute' => 'decimal:4',
        ];
    }
}
