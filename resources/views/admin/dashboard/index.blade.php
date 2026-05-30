@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#1E3A8A] dark:text-white">Dashboard</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm">Welcome back, {{ auth()->user()->name ?? 'Admin' }}. Here's what's happening today.</p>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                {{ now()->format('l, F j, Y') }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-stat-card title="Total Employees" :value="$totalEmployees ?? 0" color="blue" :trend="2.5">
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card title="Active Employees" :value="$activeEmployees ?? 0" color="green" :trend="1.2">
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card title="Pending Leaves" :value="$pendingLeaves ?? 0" color="yellow" :trend="-5.3">
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card title="Today's Present" :value="$todayPresent ?? 0" color="purple" :trend="0.8">
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <x-chart-card title="Attendance Overview" id="attendanceChart" />
        <x-chart-card title="Department Distribution" id="departmentChart" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <x-chart-card title="Payroll Trend" id="payrollChart" />
        <x-chart-card title="Leave Trends" id="leaveTrendChart" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-[#1E3A8A] dark:text-white">Recent Leaves</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-900/50">
                            <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Employee</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Leave Type</th>
                            <th class="text-center px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Days</th>
                            <th class="text-center px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Status</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($recentLeaves ?? [] as $leave)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">{{ $leave->employee ?? $leave['employee'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400">{{ $leave->leave_type ?? $leave['leave_type'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-gray-600 dark:text-gray-400">{{ $leave->days ?? $leave['days'] ?? 0 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php $status = $leave->status ?? $leave['status'] ?? ''; @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if (in_array($status, ['approved', 'Approved'])) bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                                        @elseif (in_array($status, ['pending', 'Pending'])) bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400
                                        @elseif (in_array($status, ['rejected', 'Rejected'])) bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400
                                        @else bg-gray-100 dark:bg-gray-900/30 text-gray-700 dark:text-gray-400 @endif">
                                        {{ $status ?: 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-gray-500 dark:text-gray-400">{{ $leave->date ?? $leave['date'] ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-400 dark:text-gray-500">No recent leaves</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-[#1E3A8A] dark:text-white">Recent Payroll</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-900/50">
                            <th class="text-left px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Employee</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Amount</th>
                            <th class="text-center px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Status</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider text-xs">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($recentPayroll ?? [] as $payroll)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">{{ $payroll->employee ?? $payroll['employee'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-mono text-gray-900 dark:text-white">
                                    @php $amount = $payroll->amount ?? $payroll['amount'] ?? 0; @endphp
                                    ${{ number_format((float)$amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php $status = $payroll->status ?? $payroll['status'] ?? ''; @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if (in_array($status, ['paid', 'Paid', 'completed', 'Completed'])) bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                                        @elseif (in_array($status, ['pending', 'Pending'])) bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400
                                        @elseif (in_array($status, ['processing', 'Processing'])) bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400
                                        @else bg-gray-100 dark:bg-gray-900/30 text-gray-700 dark:text-gray-400 @endif">
                                        {{ $status ?: 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-gray-500 dark:text-gray-400">{{ $payroll->date ?? $payroll['date'] ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400 dark:text-gray-500">No recent payroll entries</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const colorScheme = getComputedStyle(document.documentElement);
            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
            const textColor = isDark ? '#9CA3AF' : '#6B7280';
            const blue500 = '#3B82F6';
            const blue700 = '#1D4ED8';
            const purple500 = '#A855F7';
            const green500 = '#22C55E';
            const yellow500 = '#EAB308';
            const red500 = '#EF4444';
            const indigo500 = '#6366F1';
            const pink500 = '#EC4899';

            const attendanceData = @json($attendanceData ?? []);
            const departmentData = @json($departmentData ?? []);
            const payrollTrend = @json($payrollTrend ?? []);
            const leaveTrend = @json($leaveTrend ?? []);

            const charts = {};

            function initCharts() {
                const chartDefaults = {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            labels: { color: textColor, font: { size: 11 } }
                        }
                    },
                    scales: {
                        x: { grid: { color: gridColor }, ticks: { color: textColor, font: { size: 10 } } },
                        y: { grid: { color: gridColor }, ticks: { color: textColor, font: { size: 10 } } }
                    }
                };

                const ctx1 = document.getElementById('attendanceChart');
                if (ctx1) {
                    charts.attendance = new Chart(ctx1, {
                        type: 'line',
                        data: {
                            labels: attendanceData.labels || [],
                            datasets: [{
                                label: 'Present',
                                data: attendanceData.present || [],
                                borderColor: blue500,
                                backgroundColor: blue500 + '20',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointBackgroundColor: blue500
                            }, {
                                label: 'Absent',
                                data: attendanceData.absent || [],
                                borderColor: red500,
                                backgroundColor: red500 + '20',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointBackgroundColor: red500
                            }]
                        },
                        options: { ...chartDefaults, scales: { ...chartDefaults.scales, y: { ...chartDefaults.scales.y, beginAtZero: true } } }
                    });
                }

                const ctx2 = document.getElementById('departmentChart');
                if (ctx2) {
                    charts.department = new Chart(ctx2, {
                        type: 'doughnut',
                        data: {
                            labels: departmentData.labels || [],
                            datasets: [{
                                data: departmentData.values || [],
                                backgroundColor: [blue500, green500, yellow500, purple500, indigo500, pink500, '#F97316', '#14B8A6'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: {
                                    position: 'right',
                                    labels: { color: textColor, font: { size: 11 }, padding: 12 }
                                }
                            },
                            cutout: '65%'
                        }
                    });
                }

                const ctx3 = document.getElementById('payrollChart');
                if (ctx3) {
                    charts.payroll = new Chart(ctx3, {
                        type: 'bar',
                        data: {
                            labels: payrollTrend.labels || [],
                            datasets: [{
                                label: 'Payroll ($)',
                                data: payrollTrend.values || [],
                                backgroundColor: blue500,
                                borderRadius: 4,
                                borderSkipped: false
                            }]
                        },
                        options: { ...chartDefaults, scales: { ...chartDefaults.scales, y: { ...chartDefaults.scales.y, beginAtZero: true, ticks: { ...chartDefaults.scales.y.ticks, callback: v => '$' + v.toLocaleString() } } } }
                    });
                }

                const ctx4 = document.getElementById('leaveTrendChart');
                if (ctx4) {
                    charts.leaveTrend = new Chart(ctx4, {
                        type: 'line',
                        data: {
                            labels: leaveTrend.labels || [],
                            datasets: [{
                                label: 'Sick',
                                data: leaveTrend.sick || [],
                                borderColor: yellow500,
                                backgroundColor: yellow500 + '20',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointBackgroundColor: yellow500
                            }, {
                                label: 'Casual',
                                data: leaveTrend.casual || [],
                                borderColor: green500,
                                backgroundColor: green500 + '20',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointBackgroundColor: green500
                            }, {
                                label: 'Annual',
                                data: leaveTrend.annual || [],
                                borderColor: purple500,
                                backgroundColor: purple500 + '20',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointBackgroundColor: purple500
                            }]
                        },
                        options: { ...chartDefaults, scales: { ...chartDefaults.scales, y: { ...chartDefaults.scales.y, beginAtZero: true } } }
                    });
                }
            }

            function refreshCharts() {
                fetch('{{ route("admin.dashboard.charts") }}', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                    cache: 'no-store'
                })
                .then(r => r.ok ? r.json() : Promise.reject('Fetch failed'))
                .then(data => {
                    if (data.attendance && charts.attendance) {
                        charts.attendance.data.labels = data.attendance.labels;
                        charts.attendance.data.datasets[0].data = data.attendance.present;
                        charts.attendance.data.datasets[1].data = data.attendance.absent;
                        charts.attendance.update('none');
                    }
                    if (data.department && charts.department) {
                        charts.department.data.labels = data.department.labels;
                        charts.department.data.datasets[0].data = data.department.values;
                        charts.department.update('none');
                    }
                    if (data.payroll && charts.payroll) {
                        charts.payroll.data.labels = data.payroll.labels;
                        charts.payroll.data.datasets[0].data = data.payroll.values;
                        charts.payroll.update('none');
                    }
                    if (data.leaveTrend && charts.leaveTrend) {
                        charts.leaveTrend.data.labels = data.leaveTrend.labels;
                        charts.leaveTrend.data.datasets[0].data = data.leaveTrend.sick;
                        charts.leaveTrend.data.datasets[1].data = data.leaveTrend.casual;
                        charts.leaveTrend.data.datasets[2].data = data.leaveTrend.annual;
                        charts.leaveTrend.update('none');
                    }
                })
                .catch(() => {});
            }

            initCharts();
            setInterval(refreshCharts, 60000);
        });
    </script>
@endpush
