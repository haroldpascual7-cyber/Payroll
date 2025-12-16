@extends('layouts.app')

@section('title', 'Analytics')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Analytics Dashboard</h2>
        <div class="flex gap-2">
            <a href="{{ route('analytics.export-pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Export PDF</a>
            <a href="{{ route('analytics.export-excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Export Excel</a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="GET" action="{{ route('analytics.index') }}" class="flex gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="mt-1 block px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="mt-1 block px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Filter</button>
            </div>
        </form>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Total Payroll Expenses</h3>
                <p class="text-3xl font-bold text-blue-600">₱{{ number_format($totalPayroll, 2) }}</p>
            </div>

            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 border border-green-200">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Total Overtime Hours</h3>
                <p class="text-3xl font-bold text-green-600">{{ number_format($overtimeStats->total_overtime ?? 0, 2) }}</p>
            </div>

            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Average Overtime</h3>
                <p class="text-3xl font-bold text-purple-600">{{ number_format($overtimeStats->avg_overtime ?? 0, 2) }} hrs</p>
            </div>
            <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-lg p-6 border border-amber-200 md:col-span-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-600 mb-1">Variance vs prior period</h3>
                        <p class="text-2xl font-bold text-amber-700">
                            {{ $variance !== null ? number_format($variance, 1) . '%' : 'N/A' }}
                        </p>
                    </div>
                    <div class="text-right text-sm text-gray-500">
                        <p>Prior period: ₱{{ number_format($previousTotalPayroll, 2) }}</p>
                        <p>Current: ₱{{ number_format($totalPayroll, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Payroll Trend Chart -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Payroll Trend</h3>
                <div class="relative" style="height: 300px;">
                    <canvas id="payrollChart"></canvas>
                </div>
            </div>

            <!-- Attendance Trend Chart -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Attendance Trend</h3>
                <div class="relative" style="height: 300px;">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Deduction Distribution Chart -->
        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">Deduction Distribution</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="relative" style="height: 300px;">
                    <canvas id="deductionChart"></canvas>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded">
                        <span class="text-sm font-medium text-gray-700">SSS</span>
                        <span class="text-lg font-bold text-blue-600">₱{{ number_format($deductionDistribution->sss ?? 0, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded">
                        <span class="text-sm font-medium text-gray-700">PhilHealth</span>
                        <span class="text-lg font-bold text-green-600">₱{{ number_format($deductionDistribution->philhealth ?? 0, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded">
                        <span class="text-sm font-medium text-gray-700">Pag-IBIG</span>
                        <span class="text-lg font-bold text-yellow-600">₱{{ number_format($deductionDistribution->pagibig ?? 0, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded">
                        <span class="text-sm font-medium text-gray-700">Tax</span>
                        <span class="text-lg font-bold text-red-600">₱{{ number_format($deductionDistribution->tax ?? 0, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded">
                        <span class="text-sm font-medium text-gray-700">Other</span>
                        <span class="text-lg font-bold text-purple-600">₱{{ number_format($deductionDistribution->other ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Salary Growth Chart -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Salary Growth Trend</h3>
            <div class="relative" style="height: 300px;">
                <canvas id="salaryGrowthChart"></canvas>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Top departments by net pay</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Department</th>
                            <th class="px-4 py-3">Gross</th>
                            <th class="px-4 py-3">Net</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payrollByDepartment as $row)
                        <tr class="border-t border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-3 font-semibold text-gray-900">
                                <a href="{{ route('payrolls.index', ['department' => $row->department]) }}" class="text-blue-700 hover:underline">
                                    {{ $row->department ?? 'Unassigned' }}
                                </a>
                            </td>
                            <td class="px-4 py-3">₱{{ number_format($row->gross_total, 2) }}</td>
                            <td class="px-4 py-3">₱{{ number_format($row->net_total, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-sm text-gray-500 text-center">No payroll data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Payroll Trend Chart
    const payrollCtx = document.getElementById('payrollChart').getContext('2d');
    const payrollData = {
        labels: {!! json_encode($payrollByPeriod->pluck('date')->map(function($date) { return date('M d', strtotime($date)); })) !!},
        datasets: [{
            label: 'Payroll Expenses',
            data: {!! json_encode($payrollByPeriod->pluck('total')) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    };
    new Chart(payrollCtx, {
        type: 'line',
        data: payrollData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Attendance Trend Chart
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceData = {
        labels: {!! json_encode($attendanceTrends->pluck('date')->map(function($date) { return date('M d', strtotime($date)); })) !!},
        datasets: [{
            label: 'Total',
            data: {!! json_encode($attendanceTrends->pluck('total')) !!},
            backgroundColor: 'rgba(34, 197, 94, 0.2)',
            borderColor: 'rgb(34, 197, 94)',
            borderWidth: 2
        }, {
            label: 'Present',
            data: {!! json_encode($attendanceTrends->pluck('present')) !!},
            backgroundColor: 'rgba(59, 130, 246, 0.2)',
            borderColor: 'rgb(59, 130, 246)',
            borderWidth: 2
        }]
    };
    new Chart(attendanceCtx, {
        type: 'bar',
        data: attendanceData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Deduction Distribution Chart
    const deductionCtx = document.getElementById('deductionChart').getContext('2d');
    const deductionData = {
        labels: ['SSS', 'PhilHealth', 'Pag-IBIG', 'Tax', 'Other'],
        datasets: [{
            data: [
                {{ $deductionDistribution->sss ?? 0 }},
                {{ $deductionDistribution->philhealth ?? 0 }},
                {{ $deductionDistribution->pagibig ?? 0 }},
                {{ $deductionDistribution->tax ?? 0 }},
                {{ $deductionDistribution->other ?? 0 }}
            ],
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(234, 179, 8, 0.8)',
                'rgba(239, 68, 68, 0.8)',
                'rgba(168, 85, 247, 0.8)'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };
    new Chart(deductionCtx, {
        type: 'doughnut',
        data: deductionData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ₱' + context.parsed.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Salary Growth Chart
    const salaryCtx = document.getElementById('salaryGrowthChart').getContext('2d');
    const salaryData = {
        labels: {!! json_encode($salaryGrowth->map(function($item) { return date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)); })) !!},
        datasets: [{
            label: 'Average Salary',
            data: {!! json_encode($salaryGrowth->pluck('avg_salary')) !!},
            borderColor: 'rgb(168, 85, 247)',
            backgroundColor: 'rgba(168, 85, 247, 0.1)',
            tension: 0.4,
            fill: true
        }]
    };
    new Chart(salaryCtx, {
        type: 'line',
        data: salaryData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
