<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;
use App\Services\PayrollService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeDashboardSeeder extends Seeder
{
    /**
     * Seed a sample employee with attendance and payroll for dashboard testing.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test.employee@payroll.com'],
            [
                'name' => 'Test Employee',
                'password' => Hash::make('test1234'),
                'role' => 'Employee',
            ]
        );

        $employee = Employee::firstOrCreate(
            ['user_id' => $user->id],
            [
                'employee_number' => 'EMP' . str_pad($user->id, 5, '0', STR_PAD_LEFT),
                'first_name' => 'Test',
                'last_name' => 'Employee',
                'email' => $user->email,
                'position' => 'Analyst',
                'department' => 'Finance',
                'hire_date' => Carbon::now()->subMonths(2)->toDateString(),
                'base_salary' => 40000,
                'hourly_rate' => 250,
                'employment_status' => 'Active',
            ]
        );

        // Seed attendance for the current work week with 1 hour OT each day (9h total).
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        for ($i = 0; $i < 5; $i++) {
            $attendanceDate = $startOfWeek->copy()->addDays($i);
            $timeIn = $attendanceDate->copy()->setTime(8, 0);
            $timeOut = $attendanceDate->copy()->setTime(17, 0);

            Attendance::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'attendance_date' => $attendanceDate->toDateString(),
                ],
                [
                    'time_in' => $timeIn,
                    'time_out' => $timeOut,
                    'hours_worked' => 9,
                    'overtime_hours' => 1,
                    'night_differential_hours' => 0,
                    'status' => 'Present',
                    'leave_type' => 'None',
                    'remarks' => 'Seeded for dashboard demo',
                ]
            );
        }

        // Generate a payroll record for this month using the seeded attendance.
        $periodStart = Carbon::now()->startOfMonth();
        $periodEnd = Carbon::now()->endOfMonth();

        /** @var PayrollService $payrollService */
        $payrollService = app(PayrollService::class);
        $calc = $payrollService->calculatePayroll($employee, $periodStart, $periodEnd);

        Payroll::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'payroll_period_start' => $periodStart,
                'payroll_period_end' => $periodEnd,
            ],
            [
                'regular_hours' => $calc['regular_hours'],
                'overtime_hours' => $calc['overtime_hours'],
                'night_differential_hours' => $calc['night_differential_hours'],
                'gross_salary' => $calc['gross_salary'],
                'overtime_pay' => $calc['overtime_pay'],
                'night_differential_pay' => $calc['night_differential_pay'],
                'sss_deduction' => $calc['sss_deduction'],
                'philhealth_deduction' => $calc['philhealth_deduction'],
                'pagibig_deduction' => $calc['pagibig_deduction'],
                'withholding_tax' => $calc['withholding_tax'],
                'other_deductions' => $calc['other_deductions'],
                'total_deductions' => $calc['total_deductions'],
                'net_salary' => $calc['net_salary'],
                'base_salary_snapshot' => $employee->base_salary,
                'hourly_rate_snapshot' => $employee->hourly_rate ?? ($employee->base_salary / 160),
                'proration_factor' => $calc['proration_factor'],
                'retro_pay' => $calc['retro_pay'],
                'earning_template_total' => $calc['earning_template_total'],
                'adjustment_total' => $calc['rule_deductions'],
                'variance_flagged' => $calc['variance_flagged'],
                'status' => 'Processed',
                'processed_at' => now(),
                'cost_center' => $employee->department,
                'currency_code' => 'PHP',
                'fx_rate' => 1,
                'gross_base' => $calc['gross_salary'],
                'net_base' => $calc['net_salary'],
                'penalty_amount' => 0,
                'partial_paid_amount' => 0,
                'balance_amount' => $calc['net_salary'],
                'is_locked' => false,
            ]
        );
    }
}
