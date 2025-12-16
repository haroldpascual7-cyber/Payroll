@extends('layouts.app')

@section('title', 'Payroll')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <p class="text-sm text-gray-500">Review, filter, and export payrolls</p>
            <h2 class="text-2xl font-bold text-gray-900">Payroll</h2>
        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isHR())
        <div class="flex gap-2">
            <a href="{{ route('payrolls.export.csv', request()->query()) }}" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-200 rounded-md hover:bg-gray-50">Export CSV</a>
            <a href="{{ route('payrolls.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Process Payroll</a>
        </div>
        @endif
    </div>

    @if(isset($totals))
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
        <div class="bg-white border border-gray-200 rounded-lg p-2">
            <p class="text-xs text-gray-500 uppercase">Gross</p>
            <p class="text-lg font-semibold text-gray-900">₱{{ number_format($totals->gross ?? 0, 2) }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-2">
            <p class="text-xs text-gray-500 uppercase">Deductions</p>
            <p class="text-lg font-semibold text-gray-900">₱{{ number_format($totals->deductions ?? 0, 2) }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-2">
            <p class="text-xs text-gray-500 uppercase">Net</p>
            <p class="text-lg font-semibold text-gray-900">₱{{ number_format($totals->net ?? 0, 2) }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if(auth()->user()->isAdmin() || auth()->user()->isHR())
        <form method="GET" action="{{ route('payrolls.index') }}" class="px-4 py-3 border-b border-gray-100 grid grid-cols-1 md:grid-cols-5 gap-2 text-xs">
            <div>
                <label class="block text-xs font-medium text-gray-600">Status</label>
                <select name="status" class="mt-1 block w-full border-gray-200 rounded-md text-xs py-1 px-2">
                    <option value="">All</option>
                    @foreach(['Draft','Processed','Paid'] as $status)
                        <option value="{{ $status }}" @selected(request('status')===$status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600">Department</label>
                <select name="department" class="mt-1 block w-full border-gray-200 rounded-md text-xs py-1 px-2">
                    <option value="">All</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" @selected(request('department')===$dept)>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600">Start date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="mt-1 block w-full border-gray-200 rounded-md text-xs py-1 px-2">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600">End date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="mt-1 block w-full border-gray-200 rounded-md text-xs py-1 px-2">
            </div>
            <div class="flex items-end justify-between gap-2">
                <label class="inline-flex items-center text-xs text-gray-600">
                    <input type="checkbox" name="variance_only" value="1" class="mr-2" @checked(request('variance_only'))>
                    Variance only
                </label>
                <div class="flex gap-2">
                    <a href="{{ route('payrolls.index') }}" class="px-2 py-1 text-xs text-gray-600 border border-gray-200 rounded-md">Reset</a>
                    <button class="px-2 py-1 text-xs bg-blue-600 text-white rounded-md">Filter</button>
                </div>
            </div>
        </form>
        @endif

        <table class="min-w-full divide-y divide-gray-200 text-xs">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Gross</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Deductions</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Net</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Flags</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($payrolls as $payroll)
                <tr>
                    <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-900">{{ $payroll->employee->full_name }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-500">{{ $payroll->payroll_period_start->format('M d') }} - {{ $payroll->payroll_period_end->format('M d, Y') }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-900">₱{{ number_format($payroll->gross_salary, 2) }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-500">₱{{ number_format($payroll->total_deductions, 2) }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-xs font-medium text-gray-900">₱{{ number_format($payroll->net_salary, 2) }}</td>
                    <td class="px-3 py-2 whitespace-nowrap">
                        <span class="px-2 py-0.5 inline-flex text-xs leading-4 font-semibold rounded-full 
                            {{ $payroll->status === 'Paid' ? 'bg-green-100 text-green-800' : ($payroll->status === 'Processed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ $payroll->status }}
                        </span>
                    </td>
                    <td class="px-3 py-2 whitespace-nowrap text-xs">
                        @if($payroll->variance_flagged)
                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-semibold rounded-full bg-orange-100 text-orange-800" title="Hours variance vs expected">
                            Variance
                        </span>
                        @else
                        <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 whitespace-nowrap text-xs font-medium space-x-2">
                        <a href="{{ route('payrolls.slip', $payroll) }}" class="text-blue-600 hover:text-blue-900 text-xs">View</a>
                        <a href="{{ route('payrolls.download', $payroll) }}" class="text-green-600 hover:text-green-800 text-xs">PDF</a>
                        @if((auth()->user()->isAdmin() || auth()->user()->isHR()) && $payroll->status === 'Processed')
                        <form action="{{ route('payrolls.pay', $payroll) }}" method="POST" class="inline">
                            @csrf
                            <button class="text-indigo-600 hover:text-indigo-800 text-xs">Mark Paid</button>
                        </form>
                        <form action="{{ route('payrolls.partial-pay', $payroll) }}" method="POST" class="inline-flex items-center gap-1">
                            @csrf
                            <input type="number" step="0.01" name="amount" placeholder="Amount" class="w-20 text-xs border-gray-200 rounded">
                            <button class="text-amber-700 hover:text-amber-900 text-xs">Partial</button>
                        </form>
                        <form action="{{ route('payrolls.adjustments.add', $payroll) }}" method="POST" class="inline-flex items-center gap-1">
                            @csrf
                            <select name="type" class="text-xs border-gray-200 rounded">
                                <option value="credit">Credit</option>
                                <option value="debit">Debit</option>
                            </select>
                            <input type="number" step="0.01" name="amount" placeholder="Adj" class="w-16 text-xs border-gray-200 rounded">
                            <button class="text-xs text-gray-700 hover:text-gray-900">Add</button>
                        </form>
                        @endif

                        @if(auth()->user()->isAdmin() || auth()->user()->isHR())
                            @if(!$payroll->is_locked)
                                @if(Route::has('payrolls.destroy'))
                                    <form action="{{ route('payrolls.destroy', $payroll) }}" method="POST" class="inline" onsubmit="return confirm('Delete this payroll for {{ $payroll->employee->full_name }}? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:text-red-800 text-xs">Delete</button>
                                    </form>
                                @endif
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-3 py-2 text-center text-xs text-gray-500">No payroll records found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-4 py-3">
            {{ $payrolls->links() }}
        </div>
    </div>
</div>
@endsection

