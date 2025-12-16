<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeductionRule extends Model
{
    protected $fillable = [
        'name',
        'rule_type',
        'min_amount',
        'max_amount',
        'rate',
        'flat_amount',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_amount' => 'decimal:2',
            'max_amount' => 'decimal:2',
            'rate' => 'decimal:2',
            'flat_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}

