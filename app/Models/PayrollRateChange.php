<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollRateChange extends Model
{
    protected $fillable = [
        'employee_id',
        'effective_date',
        'base_salary',
        'hourly_rate',
    ];

    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
            'base_salary' => 'decimal:2',
            'hourly_rate' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}


