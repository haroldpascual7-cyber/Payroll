<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAttendanceSeeder extends Seeder
{
    /**
     * Seed an admin user with a linked employee record and sample attendance.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@payroll.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'Admin',
            ]
        );

        $employee = Employee::firstOrCreate(
            ['user_id' => $user->id],
            [
                'employee_number' => 'EMPADMIN01',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'email' => $user->email,
                'position' => 'Administrator',
                'department' => 'Operations',
                'hire_date' => Carbon::now()->subMonths(6)->toDateString(),
                'base_salary' => 60000,
                'hourly_rate' => 375,
                'employment_status' => 'Active',
            ]
        );

        // Ensure the employee has an employee number in case it was missing
        if (empty($employee->employee_number)) {
            $employee->update([
                'employee_number' => 'EMP' . str_pad($employee->id, 5, '0', STR_PAD_LEFT),
            ]);
        }

        // Seed attendance for the current week (Mon-Fri) with a bit of overtime
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        for ($i = 0; $i < 5; $i++) {
            $attendanceDate = $startOfWeek->copy()->addDays($i);
            $timeIn = $attendanceDate->copy()->setTime(9, 0);
            $timeOut = $attendanceDate->copy()->setTime(18, 0);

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
                    'remarks' => 'Seeded for demo',
                ]
            );
        }
    }
}
