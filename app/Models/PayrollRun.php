<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollRun extends Model
{
    protected $fillable = [
        'payroll_cycle_id',
        'period_start',
        'period_end',
        'scheduled_for',
        'status',
        'gross_total',
        'net_total',
        'notes',
        'notify_on_completion',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'scheduled_for' => 'datetime',
            'gross_total' => 'decimal:2',
            'net_total' => 'decimal:2',
            'notify_on_completion' => 'boolean',
        ];
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PayrollCycle::class, 'payroll_cycle_id');
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }
}

