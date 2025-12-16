<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollRun;
use App\Models\PayrollCycle;
use App\Models\EarningTemplate;
use App\Models\DeductionRule;
use App\Models\PayrollAuditLog;
use App\Models\PaymentFile;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PayrollService
{
    /**
     * Calculate payroll for an employee
     */
    public function calculatePayroll(Employee $employee, Carbon $startDate, Carbon $endDate): array
    {
        $rateChange = $employee->rateChanges()
            ->whereBetween('effective_date', [$startDate, $endDate])
            ->orderBy('effective_date')
            ->first();

        // Get attendance records for the period
        $attendances = $employee->attendances()
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->get();

        $regularHours = 0;
        $overtimeHours = 0;
        $nightDifferentialHours = 0;

        foreach ($attendances as $attendance) {
            $regularHours += $attendance->hours_worked;
            $overtimeHours += $attendance->overtime_hours;
            $nightDifferentialHours += $attendance->night_differential_hours;
        }

        // Handle effective-date rate change within period (simple split in half by effective date)
        $baseSalary = $employee->base_salary;
        $hourlyRate = $employee->hourly_rate ?? ($employee->base_salary / 160); // Assuming 160 hours per month

        if ($rateChange) {
            $daysTotal = max(1, $startDate->diffInDays($endDate) + 1);
            $daysBefore = max(0, $startDate->diffInDays($rateChange->effective_date));
            $daysAfter = max(0, $rateChange->effective_date->diffInDays($endDate) + 1);

            $beforeFactor = min(1, $daysBefore / $daysTotal);
            $afterFactor = min(1, $daysAfter / $daysTotal);

            $baseSalary = ($employee->base_salary * $beforeFactor) + (($rateChange->base_salary ?? $employee->base_salary) * $afterFactor);
            $hourlyRate = ($employee->hourly_rate ?? ($employee->base_salary / 160)) * $beforeFactor
                + (($rateChange->hourly_rate ?? $hourlyRate) * $afterFactor);
        }

        // Proration for mid-period joiners or unpaid leave
        $prorationFactor = $this->calculateProrationFactor($employee, $startDate, $endDate, $attendances);

        // Calculate gross salary
        $regularPay = $regularHours * $hourlyRate;
        $overtimePay = $this->calculateOvertimePay($overtimeHours, $hourlyRate);
        $nightDifferentialPay = $this->calculateNightDifferentialPay($nightDifferentialHours, $hourlyRate);
        $grossSalary = ($baseSalary * $prorationFactor) + $regularPay + $overtimePay + $nightDifferentialPay;

        // Earnings templates
        $templates = $employee->earningTemplates()->where('is_active', true)->get();
        $earningTemplateTotal = $this->applyEarningTemplates($templates, $regularHours, $hourlyRate, $startDate, $endDate);
        $grossSalary += $earningTemplateTotal;

        // Calculate deductions
        $sssDeduction = $this->calculateSSS($grossSalary);
        $philhealthDeduction = $this->calculatePhilHealth($grossSalary);
        $pagibigDeduction = $this->calculatePagIBIG($grossSalary);
        $withholdingTax = $this->calculateWithholdingTax($grossSalary, $sssDeduction, $philhealthDeduction, $pagibigDeduction);

        // Get other deductions
        $otherDeductions = $employee->deductions()
            ->where('is_active', true)
            ->where('frequency', 'Monthly')
            ->sum('amount');

        // Deduction rules engine
        $ruleDeductions = $this->applyDeductionRules($grossSalary, $otherDeductions);

        $totalDeductions = $sssDeduction + $philhealthDeduction + $pagibigDeduction + $withholdingTax + $otherDeductions + $ruleDeductions;

        // Retro pay from rate changes
        $retroPay = $this->calculateRetroPay($employee, $startDate, $endDate, $grossSalary);

        $netSalary = $grossSalary + $retroPay - $totalDeductions;

        $varianceFlagged = $this->isVariance($startDate, $endDate, $regularHours, $overtimeHours);

        return [
            'regular_hours' => $regularHours,
            'overtime_hours' => $overtimeHours,
            'night_differential_hours' => $nightDifferentialHours,
            'gross_salary' => $grossSalary,
            'overtime_pay' => $overtimePay,
            'night_differential_pay' => $nightDifferentialPay,
            'sss_deduction' => $sssDeduction,
            'philhealth_deduction' => $philhealthDeduction,
            'pagibig_deduction' => $pagibigDeduction,
            'withholding_tax' => $withholdingTax,
            'other_deductions' => $otherDeductions,
            'earning_template_total' => $earningTemplateTotal,
            'rule_deductions' => $ruleDeductions,
            'retro_pay' => $retroPay,
            'proration_factor' => $prorationFactor,
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
            'variance_flagged' => $varianceFlagged,
        ];
    }

    /**
     * Calculate overtime pay (125% of hourly rate)
     */
    public function calculateOvertimePay(float $overtimeHours, float $hourlyRate): float
    {
        return $overtimeHours * ($hourlyRate * 1.25);
    }

    /**
     * Calculate night differential pay (110% of hourly rate)
     */
    public function calculateNightDifferentialPay(float $nightDifferentialHours, float $hourlyRate): float
    {
        return $nightDifferentialHours * ($hourlyRate * 1.10);
    }

    /**
     * Calculate SSS deduction
     */
    public function calculateSSS(float $grossSalary): float
    {
        // Simplified SSS calculation - employee contribution is 3.63% of salary credit
        // For accurate calculation, use SSS contribution table
        $salaryCredit = min($grossSalary, 30000); // Max salary credit
        return round($salaryCredit * 0.0363, 2);
    }

    /**
     * Calculate PhilHealth deduction
     */
    public function calculatePhilHealth(float $grossSalary): float
    {
        // PhilHealth: 3% of monthly salary, employee pays 1.5%
        $premium = $grossSalary * 0.03;
        $employeeShare = $premium / 2; // Employee pays 50%
        return round($employeeShare, 2);
    }

    /**
     * Calculate Pag-IBIG deduction
     */
    public function calculatePagIBIG(float $grossSalary): float
    {
        // Pag-IBIG: PHP 100 for salary > 1500, PHP 50 for salary <= 1500
        return $grossSalary > 1500 ? 100 : 50;
    }

    /**
     * Calculate withholding tax (simplified BIR tax table)
     */
    public function calculateWithholdingTax(float $grossSalary, float $sss, float $philhealth, float $pagibig): float
    {
        // Taxable income = Gross - SSS - PhilHealth - Pag-IBIG
        $taxableIncome = $grossSalary - $sss - $philhealth - $pagibig;

        // Simplified tax calculation (BIR Tax Table 2023)
        if ($taxableIncome <= 20833) {
            return 0;
        } elseif ($taxableIncome <= 33333) {
            return round(($taxableIncome - 20833) * 0.20, 2);
        } elseif ($taxableIncome <= 66667) {
            return round(2500 + (($taxableIncome - 33333) * 0.25), 2);
        } elseif ($taxableIncome <= 166667) {
            return round(10833 + (($taxableIncome - 66667) * 0.30), 2);
        } elseif ($taxableIncome <= 666667) {
            return round(40833.33 + (($taxableIncome - 166667) * 0.32), 2);
        } else {
            return round(200833.33 + (($taxableIncome - 666667) * 0.35), 2);
        }
    }

    /**
     * Process payroll for an employee
     */
    public function processPayroll(Employee $employee, Carbon $startDate, Carbon $endDate, ?PayrollRun $run = null, ?PayrollCycle $cycle = null): Payroll
    {
        $calculations = $this->calculatePayroll($employee, $startDate, $endDate);

        $payroll = Payroll::create([
            'employee_id' => $employee->id,
            'payroll_cycle_id' => $cycle?->id ?? $employee->payroll_cycle_id,
            'payroll_run_id' => $run?->id,
            'payroll_period_start' => $startDate,
            'payroll_period_end' => $endDate,
            'regular_hours' => $calculations['regular_hours'],
            'overtime_hours' => $calculations['overtime_hours'],
            'night_differential_hours' => $calculations['night_differential_hours'],
            'gross_salary' => $calculations['gross_salary'],
            'overtime_pay' => $calculations['overtime_pay'],
            'night_differential_pay' => $calculations['night_differential_pay'],
            'sss_deduction' => $calculations['sss_deduction'],
            'philhealth_deduction' => $calculations['philhealth_deduction'],
            'pagibig_deduction' => $calculations['pagibig_deduction'],
            'withholding_tax' => $calculations['withholding_tax'],
            'other_deductions' => $calculations['other_deductions'],
            'earning_template_total' => $calculations['earning_template_total'],
            'adjustment_total' => $calculations['rule_deductions'],
            'retro_pay' => $calculations['retro_pay'],
            'proration_factor' => $calculations['proration_factor'],
            'total_deductions' => $calculations['total_deductions'],
            'net_salary' => $calculations['net_salary'],
            'base_salary_snapshot' => $employee->base_salary,
            'hourly_rate_snapshot' => $employee->hourly_rate ?? ($employee->base_salary / 160),
            'status' => 'Processed',
            'variance_flagged' => $calculations['variance_flagged'],
        ]);

        // Accrue PTO based on regular hours
        $employee->increment('pto_balance', round($calculations['regular_hours'] / 160, 2));

        PayrollAuditLog::create([
            'payroll_id' => $payroll->id,
            'payroll_run_id' => $run?->id,
            'action' => 'processed',
            'meta' => [
                'period_start' => $startDate->toDateString(),
                'period_end' => $endDate->toDateString(),
            ],
        ]);

        return $payroll;
    }

    /**
     * Bulk process a payroll run for a collection of employees.
     */
    public function processRun(PayrollRun $run, Collection $employees): PayrollRun
    {
        if ($run->status === 'paused') {
            return $run;
        }

        $run->update(['status' => 'processing']);

        $grossTotal = 0;
        $netTotal = 0;

        DB::transaction(function () use ($run, $employees, &$grossTotal, &$netTotal) {
            foreach ($employees as $employee) {
                $payroll = $this->processPayroll(
                    $employee,
                    Carbon::parse($run->period_start),
                    Carbon::parse($run->period_end),
                    $run,
                    $run->cycle
                );

                $grossTotal += $payroll->gross_salary;
                $netTotal += $payroll->net_salary;
            }
        });

        $run->update([
            'status' => 'completed',
            'gross_total' => $grossTotal,
            'net_total' => $netTotal,
        ]);

        if ($run->cycle) {
            $run->cycle->update([
                'last_run_date' => now()->toDateString(),
                'next_run_date' => $this->calculateNextRunDate($run->cycle),
            ]);
        }

        PayrollAuditLog::create([
            'payroll_run_id' => $run->id,
            'action' => 'run_completed',
            'meta' => [
                'gross_total' => $grossTotal,
                'net_total' => $netTotal,
                'employees_processed' => $employees->count(),
            ],
        ]);

        return $run;
    }

    /**
     * Generate a simple CSV payment file for a payroll run.
     */
    public function generatePaymentFile(PayrollRun $run): PaymentFile
    {
        $payrolls = $run->payrolls()->with('employee')->get();

        $rows = collect();
        $totalAmount = 0;

        foreach ($payrolls as $payroll) {
            $rows->push([
                'employee_number' => $payroll->employee->employee_number,
                'employee_name' => $payroll->employee->full_name,
                'bank_account' => $payroll->employee->pagibig_number ?? 'N/A',
                'net_amount' => number_format($payroll->net_salary, 2, '.', ''),
                'notes' => 'Payroll ' . $run->period_start->format('Y-m-d') . ' - ' . $run->period_end->format('Y-m-d'),
            ]);

            $totalAmount += $payroll->net_salary;
        }

        $csv = $rows->map(function ($row) {
            return implode(',', $row);
        })->prepend('Employee Number,Employee Name,Bank Account,Net Amount,Notes')->implode("\n");

        $filePath = 'payment-files/run-' . $run->id . '-' . now()->timestamp . '.csv';
        Storage::disk('public')->put($filePath, $csv);

        $paymentFile = PaymentFile::create([
            'payroll_run_id' => $run->id,
            'file_path' => $filePath,
            'status' => 'generated',
            'total_amount' => $totalAmount,
        ]);

        PayrollAuditLog::create([
            'payroll_run_id' => $run->id,
            'action' => 'payment_file_generated',
            'meta' => [
                'payment_file_id' => $paymentFile->id,
                'file_path' => $filePath,
                'total_amount' => $totalAmount,
            ],
        ]);

        Log::info('Payment file generated', ['run_id' => $run->id, 'file' => $filePath]);

        return $paymentFile;
    }

    public function calculateNextRunDate(PayrollCycle $cycle): ?string
    {
        if ($cycle->is_paused) {
            return null;
        }

        $baseDate = $cycle->next_run_date ? Carbon::parse($cycle->next_run_date) : now();

        if ($cycle->frequency === 'weekly') {
            $next = $baseDate->copy()->next($cycle->run_day_of_week ?? Carbon::MONDAY);
        } elseif ($cycle->frequency === 'biweekly') {
            $next = $baseDate->copy()->addWeeks(2)->startOfWeek(Carbon::MONDAY);
            if ($cycle->run_day_of_week !== null) {
                $next = $next->next($cycle->run_day_of_week);
            }
        } else { // monthly
            $next = $baseDate->copy()->addMonth()->setDay($cycle->run_day_of_month ?? 25);
        }

        return $next->toDateString();
    }

    protected function calculateProrationFactor(Employee $employee, Carbon $startDate, Carbon $endDate, Collection $attendances): float
    {
        $periodDays = $startDate->diffInDays($endDate) + 1;
        $daysWorked = $periodDays;

        if ($employee->hire_date && $employee->hire_date->greaterThan($startDate)) {
            $daysWorked = max(1, $endDate->diffInDays($employee->hire_date) + 1);
        }

        $unpaidLeaveDays = $attendances->where('status', 'On Leave')->count();
        $daysWorked = max(1, $daysWorked - $unpaidLeaveDays);

        return round(min(1, $daysWorked / $periodDays), 2);
    }

    protected function applyEarningTemplates(Collection $templates, float $regularHours, float $hourlyRate, Carbon $startDate, Carbon $endDate): float
    {
        $total = 0;
        $periodDays = max(1, $startDate->diffInDays($endDate) + 1);
        $monthlyFactor = min(1, $periodDays / 30);
        $annualFactor = min(1, $periodDays / 365);

        foreach ($templates as $template) {
            $baseValue = $template->pivot?->amount_override ?? $template->value;
            $amount = $baseValue;

            if ($template->calculation_type === 'per_hour') {
                $amount = $regularHours * $baseValue;
            } elseif ($template->calculation_type === 'multiplier') {
                $amount = $regularHours * $hourlyRate * $baseValue;
            }

            if ($template->frequency === 'monthly') {
                $amount = $amount * $monthlyFactor;
            } elseif ($template->frequency === 'annual') {
                $amount = $amount * $annualFactor;
            }

            $total += $amount;
        }

        return round($total, 2);
    }

    protected function applyDeductionRules(float $grossSalary, float $existingDeductions): float
    {
        $rules = DeductionRule::where('is_active', true)->get();
        $total = 0;

        foreach ($rules as $rule) {
            $basis = $grossSalary - $existingDeductions;

            if ($rule->min_amount && $basis < $rule->min_amount) {
                continue;
            }

            if ($rule->max_amount && $basis > $rule->max_amount) {
                continue;
            }

            if ($rule->flat_amount) {
                $total += $rule->flat_amount;
            }

            if ($rule->rate) {
                $total += ($basis * ($rule->rate / 100));
            }
        }

        return round($total, 2);
    }

    protected function calculateRetroPay(Employee $employee, Carbon $startDate, Carbon $endDate, float $currentGross): float
    {
        $previousPayroll = $employee->payrolls()->where('payroll_period_end', '<', $startDate)->latest('payroll_period_end')->first();

        if (!$previousPayroll || !$previousPayroll->base_salary_snapshot) {
            return 0;
        }

        $salaryDelta = $employee->base_salary - $previousPayroll->base_salary_snapshot;

        if (abs($salaryDelta) < 0.01) {
            return 0;
        }

        $periodDays = $startDate->diffInDays($endDate) + 1;
        $dailyRate = $employee->base_salary / 30;

        return round(($salaryDelta / $employee->base_salary) * ($dailyRate * $periodDays), 2);
    }

    protected function isVariance(Carbon $startDate, Carbon $endDate, float $regularHours, float $overtimeHours): bool
    {
        $days = $startDate->diffInWeekdays($endDate) + 1;
        $expectedHours = $days * 8;
        $actual = $regularHours + $overtimeHours;

        return $actual < ($expectedHours * 0.5) || $actual > ($expectedHours * 1.5);
    }
}
