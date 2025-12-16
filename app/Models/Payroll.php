<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'payroll_cycle_id',
        'payroll_run_id',
        'payroll_period_start',
        'payroll_period_end',
        'regular_hours',
        'overtime_hours',
        'night_differential_hours',
        'gross_salary',
        'overtime_pay',
        'night_differential_pay',
        'sss_deduction',
        'philhealth_deduction',
        'pagibig_deduction',
        'withholding_tax',
        'other_deductions',
        'total_deductions',
        'net_salary',
        'status',
        'notes',
        'base_salary_snapshot',
        'hourly_rate_snapshot',
        'proration_factor',
        'retro_pay',
        'earning_template_total',
        'adjustment_total',
        'variance_flagged',
        'payment_file_path',
        'cost_center',
        'currency_code',
        'fx_rate',
        'gross_base',
        'net_base',
        'penalty_amount',
        'partial_paid_amount',
        'balance_amount',
        'processed_at',
        'is_locked',
    ];

    protected function casts(): array
    {
        return [
            'payroll_period_start' => 'date',
            'payroll_period_end' => 'date',
            'regular_hours' => 'decimal:2',
            'overtime_hours' => 'decimal:2',
            'night_differential_hours' => 'decimal:2',
            'gross_salary' => 'decimal:2',
            'overtime_pay' => 'decimal:2',
            'night_differential_pay' => 'decimal:2',
            'sss_deduction' => 'decimal:2',
            'philhealth_deduction' => 'decimal:2',
            'pagibig_deduction' => 'decimal:2',
            'withholding_tax' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'base_salary_snapshot' => 'decimal:2',
            'hourly_rate_snapshot' => 'decimal:2',
            'proration_factor' => 'decimal:2',
            'retro_pay' => 'decimal:2',
            'earning_template_total' => 'decimal:2',
            'adjustment_total' => 'decimal:2',
            'variance_flagged' => 'boolean',
            'fx_rate' => 'decimal:4',
            'gross_base' => 'decimal:2',
            'net_base' => 'decimal:2',
            'penalty_amount' => 'decimal:2',
            'partial_paid_amount' => 'decimal:2',
            'balance_amount' => 'decimal:2',
            'processed_at' => 'datetime',
            'is_locked' => 'boolean',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function deductions(): HasMany
    {
        return $this->hasMany(Deduction::class);
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(PayrollCycle::class, 'payroll_cycle_id');
    }

    public function run(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class, 'payroll_run_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(PayrollApproval::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(PayrollAuditLog::class);
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(PayrollAdjustment::class);
    }

    public function partialPayments(): HasMany
    {
        return $this->hasMany(PayrollPartialPayment::class);
    }
}
