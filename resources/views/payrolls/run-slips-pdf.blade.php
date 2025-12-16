<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payroll Run Payslips</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 24px; color: #111827; }
        h1, h2 { margin: 0; }
        .header { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 8px; border: 1px solid #e5e7eb; font-size: 12px; }
        th { background: #f3f4f6; text-align: left; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Payroll Run #{{ $run->id }}</h1>
        <p>Period: {{ $run->period_start->format('M d, Y') }} - {{ $run->period_end->format('M d, Y') }}</p>
        <p>Cycle: {{ $run->cycle?->name ?? 'Adhoc' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Employee</th>
                <th>Number</th>
                <th>Department</th>
                <th>Gross</th>
                <th>Deductions</th>
                <th>Net</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payrolls as $payroll)
            <tr>
                <td>{{ $payroll->employee->full_name }}</td>
                <td>{{ $payroll->employee->employee_number }}</td>
                <td>{{ $payroll->employee->department }}</td>
                <td>₱{{ number_format($payroll->gross_salary, 2) }}</td>
                <td>₱{{ number_format($payroll->total_deductions, 2) }}</td>
                <td>₱{{ number_format($payroll->net_salary, 2) }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="3">Totals</td>
                <td>₱{{ number_format($payrolls->sum('gross_salary'), 2) }}</td>
                <td>₱{{ number_format($payrolls->sum('total_deductions'), 2) }}</td>
                <td>₱{{ number_format($payrolls->sum('net_salary'), 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>

