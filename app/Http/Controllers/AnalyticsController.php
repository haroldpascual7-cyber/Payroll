<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsController extends Controller
{

    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        
        $startDateCarbon = Carbon::parse($startDate);
        $endDateCarbon = Carbon::parse($endDate);

        // Total payroll expenses
        $totalPayroll = Payroll::whereBetween('created_at', [$startDateCarbon, $endDateCarbon])
            ->where('status', 'Processed')
            ->sum('net_salary');

        $previousStart = $startDateCarbon->copy()->subDays($startDateCarbon->diffInDays($endDateCarbon) + 1);
        $previousEnd = $startDateCarbon->copy()->subDay();
        $previousTotalPayroll = Payroll::whereBetween('created_at', [$previousStart, $previousEnd])
            ->where('status', 'Processed')
            ->sum('net_salary');
        $variance = $previousTotalPayroll > 0
            ? (($totalPayroll - $previousTotalPayroll) / $previousTotalPayroll) * 100
            : null;

        // Payroll by period
        $payrollByPeriod = Payroll::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(net_salary) as total')
        )
            ->whereBetween('created_at', [$startDateCarbon, $endDateCarbon])
            ->where('status', 'Processed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Attendance trends
        $attendanceTrends = Attendance::select(
            DB::raw('DATE(attendance_date) as date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN status = "Present" THEN 1 ELSE 0 END) as present')
        )
            ->whereBetween('attendance_date', [$startDateCarbon, $endDateCarbon])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Overtime statistics
        $overtimeStats = Attendance::select(
            DB::raw('SUM(overtime_hours) as total_overtime'),
            DB::raw('AVG(overtime_hours) as avg_overtime'),
            DB::raw('COUNT(*) as records_with_overtime')
        )
            ->whereBetween('attendance_date', [$startDateCarbon, $endDateCarbon])
            ->where('overtime_hours', '>', 0)
            ->first();

        // Deduction distribution
        $deductionDistribution = Payroll::select(
            DB::raw('SUM(sss_deduction) as sss'),
            DB::raw('SUM(philhealth_deduction) as philhealth'),
            DB::raw('SUM(pagibig_deduction) as pagibig'),
            DB::raw('SUM(withholding_tax) as tax'),
            DB::raw('SUM(other_deductions) as other')
        )
            ->whereBetween('created_at', [$startDateCarbon, $endDateCarbon])
            ->where('status', 'Processed')
            ->first();

        $payrollByDepartment = Payroll::select(
            'employees.department',
            DB::raw('SUM(net_salary) as net_total'),
            DB::raw('SUM(gross_salary) as gross_total')
        )
            ->join('employees', 'employees.id', '=', 'payrolls.employee_id')
            ->whereBetween('payrolls.created_at', [$startDateCarbon, $endDateCarbon])
            ->where('payrolls.status', 'Processed')
            ->groupBy('employees.department')
            ->orderByDesc('net_total')
            ->get();

        // Salary growth
        $salaryGrowth = Payroll::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('AVG(net_salary) as avg_salary')
        )
            ->whereBetween('created_at', [$startDateCarbon, $endDateCarbon])
            ->where('status', 'Processed')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('analytics.index', compact(
            'totalPayroll',
            'payrollByPeriod',
            'attendanceTrends',
            'overtimeStats',
            'deductionDistribution',
            'salaryGrowth',
            'startDate',
            'endDate',
            'variance',
            'previousTotalPayroll',
            'payrollByDepartment'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = Carbon::parse($request->get('start_date', Carbon::now()->startOfMonth()));
        $endDate = Carbon::parse($request->get('end_date', Carbon::now()->endOfMonth()));

        $payrolls = Payroll::with('employee')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'Processed')
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('analytics.export-pdf', compact('payrolls', 'startDate', 'endDate'));
        return $pdf->download('payroll-report-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $startDate = Carbon::parse($request->get('start_date', Carbon::now()->startOfMonth()));
        $endDate = Carbon::parse($request->get('end_date', Carbon::now()->endOfMonth()));

        $payrolls = Payroll::with('employee')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'Processed')
            ->orderByDesc('created_at')
            ->get();

        $data = [];
        foreach ($payrolls as $payroll) {
            $data[] = [
                'Employee Number' => $payroll->employee->employee_number ?? '',
                'Employee Name' => $payroll->employee->full_name ?? '',
                'Department' => $payroll->employee->department ?? '',
                'Position' => $payroll->employee->position ?? '',
                'Period Start' => optional($payroll->payroll_period_start)->format('Y-m-d'),
                'Period End' => optional($payroll->payroll_period_end)->format('Y-m-d'),
                'Regular Hours' => $payroll->regular_hours,
                'Overtime Hours' => $payroll->overtime_hours,
                'Night Diff Hours' => $payroll->night_differential_hours,
                'Overtime Pay' => $payroll->overtime_pay,
                'Night Diff Pay' => $payroll->night_differential_pay,
                'Gross Salary' => $payroll->gross_salary,
                'SSS' => $payroll->sss_deduction,
                'PhilHealth' => $payroll->philhealth_deduction,
                'Pag-IBIG' => $payroll->pagibig_deduction,
                'Tax' => $payroll->withholding_tax,
                'Other Deductions' => $payroll->other_deductions,
                'Total Deductions' => $payroll->total_deductions,
                'Net Salary' => $payroll->net_salary,
                'Status' => $payroll->status,
                'Processed On' => optional($payroll->created_at)->format('Y-m-d'),
            ];
        }

        return Excel::download(new \App\Exports\PayrollExport($data), 'payroll-report-' . date('Y-m-d') . '.xlsx');
    }
}
