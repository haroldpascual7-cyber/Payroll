<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isHR()) {
            // Admin/HR Dashboard
            $totalEmployees = Employee::where('employment_status', 'Active')->count();
            $totalPayroll = Payroll::where('status', 'Processed')
                ->whereMonth('created_at', Carbon::now()->month)
                ->sum('net_salary');
            $pendingPayrolls = Payroll::where('status', 'Draft')->count();
            $recentAttendances = Attendance::with('employee')
                ->whereDate('attendance_date', Carbon::today())
                ->latest()
                ->take(10)
                ->get();

            return view('dashboard.admin', compact('totalEmployees', 'totalPayroll', 'pendingPayrolls', 'recentAttendances'));
        } else {
            // Employee Dashboard
            $employee = $user->employee;
            
            if (!$employee) {
                // Show dashboard with message if employee profile doesn't exist
                return view('dashboard.employee', [
                    'employee' => null,
                    'latestPayroll' => null,
                    'totalHours' => 0,
                    'totalOvertime' => 0,
                    'monthlyAttendance' => collect(),
                ])->with('error', 'Your employee profile is not yet set up. Please contact HR to complete your profile.');
            }

            $latestPayroll = Payroll::where('employee_id', $employee->id)
                ->latest()
                ->first();
            
            $monthlyAttendance = Attendance::where('employee_id', $employee->id)
                ->whereMonth('attendance_date', Carbon::now()->month)
                ->get();

            $totalHours = $monthlyAttendance->sum('hours_worked');
            $totalOvertime = $monthlyAttendance->sum('overtime_hours');

            return view('dashboard.employee', compact('employee', 'latestPayroll', 'totalHours', 'totalOvertime', 'monthlyAttendance'));
        }
    }
}
