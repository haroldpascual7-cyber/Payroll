@extends('layouts.app')

@section('title', 'Payroll Automation')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-sm text-gray-500">Automation & scheduling</p>
            <h2 class="text-2xl font-bold text-gray-900">Payroll Automation</h2>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('payrolls.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50">Back to payrolls</a>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Cycles</p>
                        <h3 class="text-lg font-semibold text-gray-900">Payroll cycles</h3>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Frequency</th>
                                <th class="px-6 py-3">Group</th>
                                <th class="px-6 py-3">Next run</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cycles as $cycle)
                            <tr class="border-t border-gray-100">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $cycle->name }}</td>
                                <td class="px-6 py-4 capitalize">{{ $cycle->frequency }}</td>
                                <td class="px-6 py-4">
                                    @if($cycle->group_type)
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-blue-50 text-blue-700">
                                            {{ $cycle->group_type }} • {{ $cycle->group_value }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">All employees</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">{{ $cycle->next_run_date ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $cycle->is_paused ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $cycle->is_paused ? 'Paused' : 'Active' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('payrolls.cycles.toggle', $cycle) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                            {{ $cycle->is_paused ? 'Resume' : 'Pause' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-sm text-gray-500 text-center">No payroll cycles yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-5 border-t border-gray-100 bg-gray-50">
                    <form action="{{ route('payrolls.cycles.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @csrf
                        <div>
                            <label class="text-xs font-medium text-gray-600">Name</label>
                            <input type="text" name="name" required class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-600">Frequency</label>
                            <select name="frequency" required class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                                <option value="weekly">Weekly</option>
                                <option value="biweekly">Biweekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-600">Group type (optional)</label>
                            <input type="text" name="group_type" placeholder="department/location" class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-600">Group value</label>
                            <input type="text" name="group_value" class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-600">Run day of month</label>
                            <input type="number" name="run_day_of_month" min="1" max="28" class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-600">Run day of week</label>
                            <select name="run_day_of_week" class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                                <option value="">Any</option>
                                <option value="1">Monday</option>
                                <option value="2">Tuesday</option>
                                <option value="3">Wednesday</option>
                                <option value="4">Thursday</option>
                                <option value="5">Friday</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 lg:col-span-3 flex justify-end pt-2">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Add cycle</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Runs</p>
                        <h3 class="text-lg font-semibold text-gray-900">Scheduled payroll runs</h3>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Period</th>
                                <th class="px-6 py-3">Cycle</th>
                                <th class="px-6 py-3">Scheduled</th>
                                <th class="px-6 py-3">Totals</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($runs as $run)
                            <tr class="border-t border-gray-100 align-top">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $run->period_start->format('M d') }} - {{ $run->period_end->format('M d, Y') }}</div>
                                    <p class="text-xs text-gray-500">Processed: {{ $run->payrolls->count() }} employees</p>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $run->cycle?->name ?? 'Adhoc' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ optional($run->scheduled_for)->format('M d, Y h:i A') ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs text-gray-500">Gross ₱{{ number_format($run->gross_total, 2) }}</div>
                                    <div class="text-xs text-gray-500">Net ₱{{ number_format($run->net_total, 2) }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs
                                        @if($run->status === 'completed') bg-green-100 text-green-800
                                        @elseif($run->status === 'processing') bg-blue-100 text-blue-800
                                        @elseif($run->status === 'paused') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ ucfirst($run->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-y-2">
                                    <form action="{{ route('payrolls.runs.process', $run) }}" method="POST">
                                        @csrf
                                        <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">Process now</button>
                                    </form>
                                    @if($run->status !== 'paused')
                                    <form action="{{ route('payrolls.runs.pause', $run) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="text-yellow-700 hover:text-yellow-800 text-sm font-medium">Pause</button>
                                    </form>
                                    @else
                                    <form action="{{ route('payrolls.runs.resume', $run) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="text-green-700 hover:text-green-800 text-sm font-medium">Resume</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('payrolls.runs.payment-file', $run) }}" method="POST">
                                        @csrf
                                        <button class="text-sm font-medium text-gray-700 hover:text-gray-900">Generate payment file</button>
                                    </form>
                                    <a href="{{ route('payrolls.runs.payslips', $run) }}" class="text-sm font-medium text-green-700 hover:text-green-900 inline-block">Download payslips</a>
                                    @if($run->status === 'completed')
                                    <form action="{{ route('payrolls.runs.mark-paid', $run) }}" method="POST">
                                        @csrf
                                        <button class="text-sm font-medium text-indigo-700 hover:text-indigo-900">Mark all paid</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-sm text-gray-500 text-center">No runs scheduled yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $runs->links() }}
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Schedule a run</h3>
                <form action="{{ route('payrolls.runs.schedule') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-gray-600">Cycle</label>
                        <select name="payroll_cycle_id" class="block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                            <option value="">Adhoc</option>
                            @foreach($cycles as $cycle)
                            <option value="{{ $cycle->id }}">{{ $cycle->name }} ({{ $cycle->frequency }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-medium text-gray-600">Period start</label>
                            <input type="date" name="period_start" required class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-600">Period end</label>
                            <input type="date" name="period_end" required class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-600">Scheduled for (optional)</label>
                        <input type="datetime-local" name="scheduled_for" class="mt-1 block w-full rounded-lg border-gray-200 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <label class="inline-flex items-center text-sm text-gray-700">
                        <input type="checkbox" name="notify_on_completion" value="1" class="mr-2 rounded border-gray-300">
                        Send notification on completion
                    </label>
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Schedule run</button>
                </form>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Payment files</h3>
                </div>
                <div class="space-y-3">
                    @forelse($paymentFiles as $file)
                    <div class="border border-gray-100 rounded-lg px-3 py-2 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $file->file_path }}</p>
                            <p class="text-xs text-gray-500">Run #{{ $file->payroll_run_id }} • Total ₱{{ number_format($file->total_amount, 2) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800 capitalize">{{ $file->status }}</span>
                            <form action="{{ route('payrolls.payment-file.retry', $file) }}" method="POST">
                                @csrf
                                <button class="text-xs font-medium text-blue-700 hover:text-blue-900">Retry</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No payment files yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Approvals</h3>
                    <div class="flex gap-2">
                        <button type="button" id="bulk-approve-btn" class="px-3 py-1 text-xs font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Approve selected</button>
                        <button type="button" id="bulk-reject-btn" class="px-3 py-1 text-xs font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">Reject selected</button>
                    </div>
                </div>
                <form id="bulk-approval-form" method="POST">
                    @csrf
                    <input type="hidden" name="approval_ids" id="bulk-approval-ids">
                    <div class="space-y-3">
                        @forelse($approvals as $approval)
                        <div class="border border-gray-100 rounded-lg px-3 py-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    @if($approval->status === 'pending')
                                    <input type="checkbox" class="approval-checkbox" value="{{ $approval->id }}">
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $approval->payroll?->employee?->full_name ?? 'Bulk Run' }}</p>
                                        <p class="text-xs text-gray-500">Submitted by {{ $approval->submitter?->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-1 rounded-full text-xs capitalize
                                    @if($approval->status === 'approved') bg-green-100 text-green-800
                                    @elseif($approval->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ $approval->status }}
                                </span>
                            </div>
                            @if($approval->status === 'pending')
                            <div class="flex gap-2 mt-3">
                                <button data-modal-target="approve-modal-{{ $approval->id }}" data-modal-toggle="approve-modal-{{ $approval->id }}" class="px-3 py-1 text-xs font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Approve</button>
                                <button data-modal-target="reject-modal-{{ $approval->id }}" data-modal-toggle="reject-modal-{{ $approval->id }}" class="px-3 py-1 text-xs font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">Reject</button>
                            </div>

                            <div id="approve-modal-{{ $approval->id }}" tabindex="-1" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-25">
                                <div class="bg-white rounded-lg shadow p-4 w-full max-w-sm">
                                    <h3 class="text-sm font-semibold text-gray-900 mb-2">Approve payroll?</h3>
                                    <p class="text-xs text-gray-600 mb-4">This will mark the payroll as paid.</p>
                                    <div class="flex justify-end gap-2">
                                        <button data-modal-hide="approve-modal-{{ $approval->id }}" class="px-3 py-1 text-sm text-gray-700 border border-gray-200 rounded">Cancel</button>
                                        <form action="{{ route('payrolls.approve', $approval) }}" method="POST">
                                            @csrf
                                            <button class="px-3 py-1 text-sm text-white bg-green-600 rounded">Confirm</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div id="reject-modal-{{ $approval->id }}" tabindex="-1" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-25">
                                <div class="bg-white rounded-lg shadow p-4 w-full max-w-sm">
                                    <h3 class="text-sm font-semibold text-gray-900 mb-2">Reject payroll?</h3>
                                    <form action="{{ route('payrolls.reject', $approval) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label class="text-xs text-gray-600">Reason</label>
                                            <input type="text" name="notes" class="mt-1 w-full rounded border-gray-200 text-sm" placeholder="Reason for rejection">
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button data-modal-hide="reject-modal-{{ $approval->id }}" type="button" class="px-3 py-1 text-sm text-gray-700 border border-gray-200 rounded">Cancel</button>
                                            <button class="px-3 py-1 text-sm text-white bg-red-600 rounded">Reject</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endif
                        </div>
                        @empty
                        <p class="text-sm text-gray-500">No pending approvals.</p>
                        @endforelse
                    </div>
                </form>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Latest audit</h3>
                </div>
                <div class="space-y-2 text-sm">
                    @forelse($auditLogs as $log)
                    <div class="flex justify-between border border-gray-100 rounded-lg px-3 py-2">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $log->action }}</p>
                            <p class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }} by {{ $log->actor?->name ?? 'System' }}</p>
                        </div>
                        <span class="text-xs text-gray-400">#{{ $log->id }}</span>
                    </div>
                    @empty
                    <p class="text-xs text-gray-500">No audit entries.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Alerts</h3>
                </div>
                @if($agedProcessed->isNotEmpty())
                <div class="border border-amber-100 bg-amber-50 rounded-lg p-3">
                    <p class="text-xs font-semibold text-amber-800 mb-1">Unpaid > 14 days</p>
                    @foreach($agedProcessed as $payroll)
                    <div class="flex justify-between text-xs text-amber-900">
                        <span>{{ $payroll->employee->full_name }} ({{ $payroll->payroll_period_end->format('M d') }})</span>
                        <span>₱{{ number_format($payroll->net_salary, 2) }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                @if($varianceAlerts->isNotEmpty())
                <div class="border border-orange-100 bg-orange-50 rounded-lg p-3">
                    <p class="text-xs font-semibold text-orange-800 mb-1">Variance flagged</p>
                    @foreach($varianceAlerts as $payroll)
                    <div class="flex justify-between text-xs text-orange-900">
                        <span>{{ $payroll->employee->full_name }} ({{ $payroll->payroll_period_end->format('M d') }})</span>
                        <span>{{ number_format($payroll->regular_hours + $payroll->overtime_hours, 2) }} hrs</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Latest time import</h3>
                @if($latestImport)
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
                        <p class="text-xs text-blue-700 uppercase">Total rows</p>
                        <p class="text-lg font-semibold text-blue-900">{{ $latestImport->total_rows }}</p>
                    </div>
                    <div class="bg-red-50 border border-red-100 rounded-lg p-3">
                        <p class="text-xs text-red-700 uppercase">Invalid rows</p>
                        <p class="text-lg font-semibold text-red-900">{{ $latestImport->invalid_rows }}</p>
                    </div>
                    <div class="bg-amber-50 border border-amber-100 rounded-lg p-3">
                        <p class="text-xs text-amber-700 uppercase">Variance flagged</p>
                        <p class="text-lg font-semibold text-amber-900">{{ $latestImport->variance_flagged }}</p>
                    </div>
                    <div class="bg-green-50 border border-green-100 rounded-lg p-3">
    <p class="text-xs text-green-700 uppercase">Successful rows</p>
    <p class="text-lg font-semibold text-green-900">{{ $latestImport->successful_rows }}</p>
</div>

                </div>
                <p class="text-xs text-gray-500 mt-2">File: {{ $latestImport->file_name }}</p>
                @else
                <p class="text-sm text-gray-500">No imports yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    const approveBtn = document.getElementById('bulk-approve-btn');
    const rejectBtn = document.getElementById('bulk-reject-btn');
    const hiddenInput = document.getElementById('bulk-approval-ids');
    const form = document.getElementById('bulk-approval-form');
    function selectedIds() {
        return Array.from(document.querySelectorAll('.approval-checkbox:checked')).map(cb => cb.value);
    }
    function submitBulk(actionRoute) {
        const ids = selectedIds();
        if (ids.length === 0) return;
        hiddenInput.value = ids;
        form.action = actionRoute;
        form.submit();
    }
    approveBtn?.addEventListener('click', () => submitBulk('{{ route('payrolls.approve.bulk') }}'));
    rejectBtn?.addEventListener('click', () => submitBulk('{{ route('payrolls.reject.bulk') }}'));
</script>
@endsection

