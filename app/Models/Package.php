<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_bn',
        'price',
        'minutes',
        'bonus_minutes',
        'validity_days',
        'description',
        'description_bn',
        'badge',
        'badge_bn',
        'is_highlighted',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'minutes' => 'integer',
            'bonus_minutes' => 'integer',
            'validity_days' => 'integer',
            'is_highlighted' => 'boolean',
        ];
    }
}