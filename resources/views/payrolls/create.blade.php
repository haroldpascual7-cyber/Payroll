@extends('layouts.app')

@section('title', 'Process Payroll')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Process Payroll</h2>
            <span id="previewStatus" class="hidden text-sm text-blue-700">Preview ready</span>
        </div>
        
        <form method="POST" action="{{ route('payrolls.store') }}" class="space-y-6" id="payrollForm">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Employee *</label>
                <select name="employee_id" id="employee_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">Select Employee</option>
                    @foreach($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->full_name }} ({{ $employee->employee_number }})</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Payroll Period Start *</label>
                <input type="date" name="payroll_period_start" id="payroll_period_start" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Payroll Period End *</label>
                <input type="date" name="payroll_period_end" id="payroll_period_end" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Payroll Cycle (optional)</label>
                <select name="payroll_cycle_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">Use employee default</option>
                    @foreach($cycles as $cycle)
                    <option value="{{ $cycle->id }}">{{ $cycle->name }} ({{ $cycle->frequency }})</option>
                    @endforeach
                </select>
            </div>
            
            <div class="bg-gray-50 border border-dashed border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Gross-to-net preview</p>
                        <p class="text-xs text-gray-500">Simulate earnings, deductions, and net pay before saving.</p>
                    </div>
                    <button type="button" id="previewButton" class="px-3 py-2 text-sm font-medium text-blue-700 bg-blue-50 rounded-md hover:bg-blue-100">Preview</button>
                </div>
                <dl class="grid grid-cols-2 gap-3 mt-4 text-sm" id="previewPanel" hidden>
                    <div><dt class="text-gray-500">Gross</dt><dd class="font-semibold text-gray-900" id="previewGross">—</dd></div>
                    <div><dt class="text-gray-500">Net</dt><dd class="font-semibold text-gray-900" id="previewNet">—</dd></div>
                    <div><dt class="text-gray-500">Deductions</dt><dd class="font-semibold text-gray-900" id="previewDeductions">—</dd></div>
                    <div><dt class="text-gray-500">Overtime</dt><dd class="font-semibold text-gray-900" id="previewOvertime">—</dd></div>
                </dl>
                <p class="text-xs text-red-600 mt-2 hidden" id="previewError"></p>
            </div>
            
            <div class="flex justify-end gap-4">
                <a href="{{ route('payrolls.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Process Payroll</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.getElementById('previewButton').addEventListener('click', async () => {
        const employee = document.getElementById('employee_id').value;
        const start = document.getElementById('payroll_period_start').value;
        const end = document.getElementById('payroll_period_end').value;
        const errorEl = document.getElementById('previewError');
        const panel = document.getElementById('previewPanel');
        const status = document.getElementById('previewStatus');

        errorEl.classList.add('hidden');
        panel.hidden = true;

        if (!employee || !start || !end) {
            errorEl.textContent = 'Employee and dates are required for preview.';
            errorEl.classList.remove('hidden');
            return;
        }

        try {
            const response = await fetch('{{ route('payrolls.preview') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    employee_id: employee,
                    payroll_period_start: start,
                    payroll_period_end: end
                })
            });

            if (!response.ok) {
                throw new Error('Preview failed');
            }

            const json = await response.json();
            const data = json.data;
            document.getElementById('previewGross').textContent = `₱${Number(data.gross_salary).toFixed(2)}`;
            document.getElementById('previewNet').textContent = `₱${Number(data.net_salary).toFixed(2)}`;
            document.getElementById('previewDeductions').textContent = `₱${Number(data.total_deductions).toFixed(2)}`;
            document.getElementById('previewOvertime').textContent = `${Number(data.overtime_hours).toFixed(2)} hrs / ₱${Number(data.overtime_pay).toFixed(2)}`;
            panel.hidden = false;
            status.classList.remove('hidden');
        } catch (e) {
            errorEl.textContent = 'Could not calculate preview. Please check inputs.';
            errorEl.classList.remove('hidden');
        }
    });
</script>
@endsection

