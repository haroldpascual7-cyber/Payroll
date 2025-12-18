<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Backup;
use App\Models\Deduction;
use App\Models\DeductionRule;
use App\Models\EarningTemplate;
use App\Models\Employee;
use App\Models\PaymentFile;
use App\Models\Payroll;
use App\Models\PayrollAdjustment;
use App\Models\PayrollApproval;
use App\Models\PayrollAuditLog;
use App\Models\PayrollCycle;
use App\Models\PayrollPartialPayment;
use App\Models\PayrollRateChange;
use App\Models\PayrollRun;
use App\Models\TimeImport;
use App\Models\User;
use App\Services\PayrollService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SampleDataSeeder extends Seeder
{
    /**
     * Seed representative data across all core tables for demos/tests.
     */
    public function run(): void
    {
        // Users
        $admin = $this->seedUser('Admin', 'admin@payroll.com', 'admin123');
        $hr = $this->seedUser('HR Manager', 'hr@payroll.com', 'hr12345', 'HR');
        $employees = collect([
            ['name' => 'Alice Rivera', 'email' => 'alice@payroll.com', 'dept' => 'Finance', 'position' => 'Analyst', 'base_salary' => 42000, 'hourly_rate' => 262.5],
            ['name' => 'Brian Santos', 'email' => 'brian@payroll.com', 'dept' => 'Engineering', 'position' => 'Developer', 'base_salary' => 60000, 'hourly_rate' => 375],
            ['name' => 'Carla Dizon', 'email' => 'carla@payroll.com', 'dept' => 'Operations', 'position' => 'Coordinator', 'base_salary' => 38000, 'hourly_rate' => 237.5],
        ])->map(function ($data) {
            [$first, $last] = explode(' ', $data['name'], 2);
            $user = $this->seedUser($data['name'], $data['email'], 'employee123', 'Employee');

            return Employee::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_number' => 'EMP' . str_pad($user->id, 5, '0', STR_PAD_LEFT),
                    'first_name' => $first,
                    'last_name' => $last,
                    'email' => $user->email,
                    'position' => $data['position'],
                    'department' => $data['dept'],
                    'hire_date' => Carbon::now()->subMonths(4)->toDateString(),
                    'base_salary' => $data['base_salary'],
                    'hourly_rate' => $data['hourly_rate'],
                    'employment_status' => 'Active',
                ]
            );
        });

        // HR employee profile (if needed)
        Employee::firstOrCreate(
            ['user_id' => $hr->id],
            [
                'employee_number' => 'EMP' . str_pad($hr->id, 5, '0', STR_PAD_LEFT),
                'first_name' => 'HR',
                'last_name' => 'Manager',
                'email' => $hr->email,
                'position' => 'HR Manager',
                'department' => 'HR',
                'hire_date' => Carbon::now()->subYear()->toDateString(),
                'base_salary' => 50000,
                'hourly_rate' => 312.5,
                'employment_status' => 'Active',
            ]
        );

        // Deduction rules and earning templates
        DeductionRule::firstOrCreate(
            ['name' => 'Health Buffer'],
            ['rule_type' => 'custom', 'rate' => 2.5, 'min_amount' => 0, 'max_amount' => 150000, 'is_active' => true]
        );

        $transport = EarningTemplate::firstOrCreate(
            ['name' => 'Transport Allowance'],
            ['calculation_type' => 'fixed', 'value' => 1500, 'frequency' => 'monthly', 'is_active' => true]
        );

        // Payroll cycles
        $cycleMonthly = PayrollCycle::firstOrCreate(
            ['name' => 'Monthly'],
            [
                'frequency' => 'monthly',
                'run_day_of_month' => 25,
                'is_paused' => false,
                'next_run_date' => Carbon::now()->endOfMonth()->toDateString(),
            ]
        );

        // Payroll run
        $periodStart = Carbon::now()->startOfMonth();
        $periodEnd = Carbon::now()->endOfMonth();
        $run = PayrollRun::firstOrCreate(
            ['payroll_cycle_id' => $cycleMonthly->id, 'period_start' => $periodStart, 'period_end' => $periodEnd],
            [
                'scheduled_for' => Carbon::now()->addDays(1),
                'status' => 'completed',
                'gross_total' => 0,
                'net_total' => 0,
                'notify_on_completion' => false,
            ]
        );

        // Attendance + payroll per employee
        /** @var PayrollService $payrollService */
        $payrollService = app(PayrollService::class);
        $grossTotal = 0;
        $netTotal = 0;

        foreach ($employees as $employee) {
            // Seed recent week attendance
            $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
            for ($i = 0; $i < 5; $i++) {
                $attendanceDate = $startOfWeek->copy()->addDays($i);
                $timeIn = $attendanceDate->copy()->setTime(9, 0);
                $timeOut = $attendanceDate->copy()->setTime(18, 0);

                Attendance::updateOrCreate(
                    ['employee_id' => $employee->id, 'attendance_date' => $attendanceDate->toDateString()],
                    [
                        'time_in' => $timeIn,
                        'time_out' => $timeOut,
                        'hours_worked' => 8,
                        'overtime_hours' => 1,
                        'night_differential_hours' => 0,
                        'status' => 'Present',
                        'leave_type' => 'None',
                        'remarks' => 'Seed sample',
                    ]
                );
            }

            // Attach earning template
            $employee->earningTemplates()->syncWithoutDetaching([$transport->id => ['amount_override' => null]]);

            // Optional rate change for variance
            PayrollRateChange::firstOrCreate(
                ['employee_id' => $employee->id, 'effective_date' => Carbon::now()->subWeeks(3)->toDateString()],
                ['base_salary' => $employee->base_salary * 1.05, 'hourly_rate' => ($employee->hourly_rate ?? ($employee->base_salary / 160)) * 1.05]
            );

            // Deductions
            Deduction::updateOrCreate(
                ['employee_id' => $employee->id, 'deduction_type' => 'Loan'],
                [
                    'description' => 'Pag-IBIG Loan',
                    'amount' => 500,
                    'frequency' => 'Monthly',
                    'effective_date' => Carbon::now()->subMonths(1)->toDateString(),
                    'is_active' => true,
                ]
            );

            // Payroll
            $payroll = Payroll::where('employee_id', $employee->id)
                ->whereDate('payroll_period_start', $periodStart)
                ->whereDate('payroll_period_end', $periodEnd)
                ->first();

            if (!$payroll) {
                $payroll = $payrollService->processPayroll($employee, $periodStart, $periodEnd, $run, $cycleMonthly);
            }

            $grossTotal += $payroll->gross_salary;
            $netTotal += $payroll->net_salary;

            // Approval + partial payment + adjustment
            PayrollApproval::updateOrCreate(
                ['payroll_id' => $payroll->id],
                ['submitted_by' => $admin->id, 'approved_by' => $hr->id, 'status' => 'approved', 'notes' => 'Seed approval']
            );

            PayrollPartialPayment::firstOrCreate(
                ['payroll_id' => $payroll->id, 'amount' => round($payroll->net_salary * 0.5, 2)],
                ['paid_at' => Carbon::now()->subDays(2), 'notes' => 'Seed partial payment']
            );

            PayrollAdjustment::firstOrCreate(
                ['payroll_id' => $payroll->id, 'type' => 'credit', 'amount' => 250],
                ['reason' => 'Performance bonus']
            );

            PayrollAuditLog::firstOrCreate(
                ['payroll_id' => $payroll->id, 'action' => 'processed'],
                [
                    'actor_id' => $admin->id,
                    'meta' => ['seed' => true, 'period_start' => $periodStart->toDateString(), 'period_end' => $periodEnd->toDateString()],
                ]
            );
        }

        // Update run totals
        $run->update(['gross_total' => $grossTotal, 'net_total' => $netTotal]);

        // Payment file
        $filePath = 'payment-files/run-' . $run->id . '-seed.csv';
        Storage::disk('public')->put($filePath, "Employee Number,Employee Name,Bank Account,Net Amount,Notes\n");
        PaymentFile::firstOrCreate(
            ['payroll_run_id' => $run->id],
            ['file_path' => $filePath, 'status' => 'generated', 'total_amount' => $netTotal]
        );

        // Time import record
        TimeImport::firstOrCreate(
            ['file_name' => 'seed-attendance.csv'],
            ['imported_by' => $admin->id, 'status' => 'processed', 'total_rows' => 15, 'invalid_rows' => 0, 'variance_flagged' => 0]
        );

        // Backup record
        $backupPath = 'backups/seed-backup.sql';
        Storage::put($backupPath, '-- seed backup stub');
        Backup::firstOrCreate(
            ['file_path' => $backupPath],
            [
                'backup_name' => 'Seed Backup',
                'file_size' => '1 KB',
                'backup_type' => 'Full',
                'description' => 'Demo backup entry',
                'created_by' => $admin->id,
            ]
        );
    }

    private function seedUser(string $name, string $email, string $password, string $role = 'Admin'): User
    {
        return User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
            ]
        );
    }
}
