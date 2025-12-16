@extends('layouts.app')

@section('title', 'Payroll #' . $payroll->id)

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Payroll #{{ $payroll->id }} — {{ $payroll->employee->full_name }}</h2>
        <span class="text-sm text-gray-600">{{ $payroll->status }}</span>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <p><strong>Period:</strong> {{ $payroll->payroll_period_start?->format('Y-m-d') }} — {{ $payroll->payroll_period_end?->format('Y-m-d') }}</p>
            <p><strong>Department:</strong> {{ $payroll->employee->department }}</p>
            <p><strong>Cost Center:</strong> {{ $payroll->cost_center }}</p>
        </div>
        <div class="text-right">
            <p><strong>Gross Salary:</strong> {{ number_format($payroll->gross_salary, 2) }}</p>
            <p><strong>Total Deductions:</strong> {{ number_format($payroll->total_deductions, 2) }}</p>
            <p class="text-xl font-bold"><strong>Net Salary:</strong> {{ number_format($payroll->net_salary, 2) }}</p>
        </div>
    </div>

    <h3 class="mt-6 font-semibold">Deductions</h3>
    @if($payroll->deductions->isEmpty())
        <p class="text-sm text-gray-600">No deductions recorded.</p>
    @else
        <table class="w-full mt-2 table-auto text-sm">
            <thead>
                <tr>
                    <th class="text-left">Type</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payroll->deductions as $d)
                    <tr>
                        <td>{{ $d->description ?? ucfirst($d->type) }}</td>
                        <td class="text-right">{{ number_format($d->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="mt-6 flex space-x-2">
        <a href="{{ route('payrolls.index') }}" class="px-3 py-2 bg-gray-100 rounded">Back</a>
        @if(auth()->user()->isAdmin() || auth()->user()->isHR())
            <a href="{{ route('payrolls.edit', $payroll) }}" class="px-3 py-2 bg-blue-600 text-white rounded">Edit</a>
        @endif
    </div>
</div>
@endsection
