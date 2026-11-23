<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'minutes',
        'validity_days',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'minutes' => 'integer',
            'validity_days' => 'integer',
        ];
    }
}