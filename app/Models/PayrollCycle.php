<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollCycle extends Model
{
    protected $fillable = [
        'name',
        'frequency',
        'group_type',
        'group_value',
        'run_day_of_month',
        'run_day_of_week',
        'next_run_date',
        'last_run_date',
        'is_paused',
    ];

    protected function casts(): array
    {
        return [
            'run_day_of_month' => 'integer',
            'run_day_of_week' => 'integer',
            'next_run_date' => 'date',
            'last_run_date' => 'date',
            'is_paused' => 'boolean',
        ];
    }

    public function runs(): HasMany
    {
        return $this->hasMany(PayrollRun::class);
    }
}

