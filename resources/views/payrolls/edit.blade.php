@extends('layouts.app')

@section('title', 'Edit Payroll #' . $payroll->id)

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-lg font-semibold mb-4">Edit Payroll #{{ $payroll->id }} — {{ $payroll->employee->full_name }}</h2>

    <form method="POST" action="{{ route('payrolls.update', $payroll) }}">
        @csrf
        @method('PUT')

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

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 block w-1/3 rounded border-gray-300">
                <option value="Draft" {{ $payroll->status === 'Draft' ? 'selected' : '' }}>Draft</option>
                <option value="Processed" {{ $payroll->status === 'Processed' ? 'selected' : '' }}>Processed</option>
                <option value="Paid" {{ $payroll->status === 'Paid' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea name="notes" rows="4" class="mt-1 block w-full rounded border-gray-300">{{ old('notes', $payroll->notes) }}</textarea>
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
            <a href="{{ route('payrolls.show', $payroll) }}" class="px-3 py-2 bg-gray-100 rounded">Cancel</a>
            <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded">Save</button>
        </div>
    </form>
</div>
@endsection
