<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payroll Slip - {{ $payroll->employee->full_name }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        .total { font-weight: bold; font-size: 18px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Payroll Slip</h1>
        <p>{{ $payroll->payroll_period_start->format('F d') }} - {{ $payroll->payroll_period_end->format('F d, Y') }}</p>
    </div>
    
    <div class="section">
        <h3>Employee Information</h3>
        <p><strong>Name:</strong> {{ $payroll->employee->full_name }}</p>
        <p><strong>Employee Number:</strong> {{ $payroll->employee->employee_number }}</p>
        <p><strong>Position:</strong> {{ $payroll->employee->position }}</p>
        <p><strong>Department:</strong> {{ $payroll->employee->department }}</p>
    </div>
    
    <div class="section">
        <h3>Earnings</h3>
        <table>
            <tr>
                <td>Base Salary</td>
                <td class="text-right">₱{{ number_format($payroll->employee->base_salary, 2) }}</td>
            </tr>
            <tr>
                <td>Regular Hours ({{ number_format($payroll->regular_hours, 2) }})</td>
                <td class="text-right">₱{{ number_format($payroll->regular_hours * ($payroll->employee->hourly_rate ?? 0), 2) }}</td>
            </tr>
            <tr>
                <td>Overtime Pay ({{ number_format($payroll->overtime_hours, 2) }} hrs)</td>
                <td class="text-right">₱{{ number_format($payroll->overtime_pay, 2) }}</td>
            </tr>
            <tr>
                <td>Night Differential ({{ number_format($payroll->night_differential_hours, 2) }} hrs)</td>
                <td class="text-right">₱{{ number_format($payroll->night_differential_pay, 2) }}</td>
            </tr>
            <tr class="total">
                <td>Gross Salary</td>
                <td class="text-right">₱{{ number_format($payroll->gross_salary, 2) }}</td>
            </tr>
        </table>
    </div>
    
    <div class="section">
        <h3>Deductions</h3>
        <table>
            <tr>
                <td>SSS</td>
                <td class="text-right">₱{{ number_format($payroll->sss_deduction, 2) }}</td>
            </tr>
            <tr>
                <td>PhilHealth</td>
                <td class="text-right">₱{{ number_format($payroll->philhealth_deduction, 2) }}</td>
            </tr>
            <tr>
                <td>Pag-IBIG</td>
                <td class="text-right">₱{{ number_format($payroll->pagibig_deduction, 2) }}</td>
            </tr>
            <tr>
                <td>Withholding Tax</td>
                <td class="text-right">₱{{ number_format($payroll->withholding_tax, 2) }}</td>
            </tr>
            <tr>
                <td>Other Deductions</td>
                <td class="text-right">₱{{ number_format($payroll->other_deductions, 2) }}</td>
            </tr>
            <tr class="total">
                <td>Total Deductions</td>
                <td class="text-right">₱{{ number_format($payroll->total_deductions, 2) }}</td>
            </tr>
        </table>
    </div>
    
    <div class="section total">
        <h2>Net Salary: ₱{{ number_format($payroll->net_salary, 2) }}</h2>
    </div>
</body>
</html>

