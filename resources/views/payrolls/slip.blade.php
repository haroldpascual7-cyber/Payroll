@extends('layouts.app')

@section('title', 'Payroll Slip')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg p-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Payroll Slip</h2>
            <p class="text-gray-600 mt-2">{{ $payroll->payroll_period_start->format('F d') }} - {{ $payroll->payroll_period_end->format('F d, Y') }}</p>
        </div>
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Employee Information</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Name</p>
                    <p class="font-medium">{{ $payroll->employee->full_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Employee Number</p>
                    <p class="font-medium">{{ $payroll->employee->employee_number }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Position</p>
                    <p class="font-medium">{{ $payroll->employee->position }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Department</p>
                    <p class="font-medium">{{ $payroll->employee->department }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Payroll cycle</p>
                    <p class="font-medium">{{ $payroll->cycle?->name ?? 'Default' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Variance flagged</p>
                    <p class="font-medium">{{ $payroll->variance_flagged ? 'Yes' : 'No' }}</p>
                </div>
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-4">Earnings</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Base Salary</span>
                    <span>₱{{ number_format($payroll->employee->base_salary, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Regular Hours ({{ number_format($payroll->regular_hours, 2) }})</span>
                    <span>₱{{ number_format($payroll->regular_hours * ($payroll->employee->hourly_rate ?? 0), 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Overtime Hours ({{ number_format($payroll->overtime_hours, 2) }})</span>
                    <span>₱{{ number_format($payroll->overtime_pay, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Night Differential ({{ number_format($payroll->night_differential_hours, 2) }})</span>
                    <span>₱{{ number_format($payroll->night_differential_pay, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Earning Templates</span>
                    <span>₱{{ number_format($payroll->earning_template_total, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Retro Pay</span>
                    <span>₱{{ number_format($payroll->retro_pay, 2) }}</span>
                </div>
                <div class="flex justify-between font-semibold border-t pt-2">
                    <span>Gross Salary</span>
                    <span>₱{{ number_format($payroll->gross_salary, 2) }}</span>
                </div>
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-4">Deductions</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>SSS</span>
                    <span>₱{{ number_format($payroll->sss_deduction, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>PhilHealth</span>
                    <span>₱{{ number_format($payroll->philhealth_deduction, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Pag-IBIG</span>
                    <span>₱{{ number_format($payroll->pagibig_deduction, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Withholding Tax</span>
                    <span>₱{{ number_format($payroll->withholding_tax, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Other Deductions</span>
                    <span>₱{{ number_format($payroll->other_deductions, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Rule-based Adjustments</span>
                    <span>₱{{ number_format($payroll->adjustment_total, 2) }}</span>
                </div>
                <div class="flex justify-between font-semibold border-t pt-2">
                    <span>Total Deductions</span>
                    <span>₱{{ number_format($payroll->total_deductions, 2) }}</span>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-lg p-4 mb-6">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-900">Net Salary</span>
                <span class="text-2xl font-bold text-blue-600">₱{{ number_format($payroll->net_salary, 2) }}</span>
            </div>
        </div>
        
        <div class="flex justify-end gap-4">
            <a href="{{ route('payrolls.download', $payroll) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Download PDF</a>
            <a href="{{ route('payrolls.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Back</a>
        </div>
    </div>
</div>
@endsection

