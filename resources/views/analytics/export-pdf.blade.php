<!DOCTYPE html>
<html>
<head>
    <title>Analytics Report</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 5px; font-size: 12px; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>

    <h2>Payroll Analytics Report</h2>

    <p>Period: {{ \Carbon\Carbon::parse($startDate)->format('Y-m-d') }} - {{ \Carbon\Carbon::parse($endDate)->format('Y-m-d') }}</p>

    <table>
        <thead>
            <tr>
                <th>Emp #</th>
                <th>Name</th>
                <th>Department</th>
                <th>Position</th>
                <th>Period Start</th>
                <th>Period End</th>
                <th>Regular Hrs</th>
                <th>OT Hrs</th>
                <th>ND Hrs</th>
                <th>Overtime Pay</th>
                <th>Night Diff Pay</th>
                <th>Gross Salary</th>
                <th>SSS</th>
                <th>PhilHealth</th>
                <th>Pag-IBIG</th>
                <th>Tax</th>
                <th>Other Deduct.</th>
                <th>Total Deduct.</th>
                <th>Net Salary</th>
                <th>Status</th>
                <th>Processed On</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payrolls as $p)
                <tr>
                    <td>{{ $p->employee->employee_number ?? 'N/A' }}</td>
                    <td>{{ $p->employee->full_name ?? 'N/A' }}</td>
                    <td>{{ $p->employee->department ?? '—' }}</td>
                    <td>{{ $p->employee->position ?? '—' }}</td>
                    <td>{{ optional($p->payroll_period_start)->format('Y-m-d') }}</td>
                    <td>{{ optional($p->payroll_period_end)->format('Y-m-d') }}</td>
                    <td>{{ number_format($p->regular_hours, 2) }}</td>
                    <td>{{ number_format($p->overtime_hours, 2) }}</td>
                    <td>{{ number_format($p->night_differential_hours, 2) }}</td>
                    <td>{{ number_format($p->overtime_pay, 2) }}</td>
                    <td>{{ number_format($p->night_differential_pay, 2) }}</td>
                    <td>{{ number_format($p->gross_salary, 2) }}</td>
                    <td>{{ number_format($p->sss_deduction, 2) }}</td>
                    <td>{{ number_format($p->philhealth_deduction, 2) }}</td>
                    <td>{{ number_format($p->pagibig_deduction, 2) }}</td>
                    <td>{{ number_format($p->withholding_tax, 2) }}</td>
                    <td>{{ number_format($p->other_deductions, 2) }}</td>
                    <td>{{ number_format($p->total_deductions, 2) }}</td>
                    <td>{{ number_format($p->net_salary, 2) }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                    <td>{{ $p->created_at->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
