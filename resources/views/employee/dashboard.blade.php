@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Welcome back, {{ $employee->name }}!</h1>
            <p class="text-[#64748B] text-sm mt-1">Here's your overview for today.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Attendance Status</p>
                <p class="text-lg font-semibold mt-1 {{ $isCheckedIn ? 'text-green-600' : 'text-[#64748B]' }}">
                    {{ $isCheckedIn ? 'Checked In' : 'Not Checked In' }}
                </p>
                @if ($isCheckedIn && $attendance)
                    <p class="text-xs text-[#64748B] mt-1">Since {{ \Carbon\Carbon::parse($attendance->checked_in_at)->format('h:i A') }}</p>
                @endif
            </div>
            <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route($isCheckedIn ? 'employee.check-out' : 'employee.check-in') }}">
                @csrf
                <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
                <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>
                <button type="submit" :disabled="loading" class="inline-flex items-center px-6 py-3 text-sm font-medium rounded-lg transition-colors {{ $isCheckedIn ? 'bg-red-50 text-red-600 hover:bg-red-100 border border-red-200' : 'bg-[#1E3A8A] text-white hover:bg-[#1E3A8A]/90' }}">
                    <span x-show="!loading">{{ $isCheckedIn ? 'Check Out' : 'Check In' }}</span>
                    <span x-show="loading">Processing...</span>
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Today's Attendance" value="{{ $todayAttendance }}" color="blue" icon='<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>' />
        <x-stat-card title="Attendance Rate" value="{{ $attendanceRate }}%" color="green" icon='<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>' />
        <x-stat-card title="Pending Leaves" value="{{ $pendingLeaves }}" color="yellow" icon='<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
        <x-stat-card title="Approved Leaves" value="{{ $approvedLeaves }}" color="purple" icon='<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-[#1E3A8A] mb-4">Leave Balances</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($leaveBalances as $balance)
                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $balance->leaveType->name ?? 'Leave' }}</p>
                    <div class="flex items-baseline gap-1 mt-2">
                        <span class="text-2xl font-bold text-[#1E3A8A]">{{ $balance->remaining }}</span>
                        <span class="text-sm text-[#64748B]">/ {{ $balance->total }} days</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 mt-2">
                        <div class="bg-[#1E3A8A] h-2 rounded-full" style="width: {{ $balance->total > 0 ? ($balance->used / $balance->total) * 100 : 0 }}%"></div>
                    </div>
                    <p class="text-xs text-[#64748B] mt-1">{{ $balance->used }} used</p>
                </div>
            @empty
                <p class="text-sm text-[#64748B] col-span-full">No leave balances available.</p>
            @endforelse
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-[#1E3A8A]">Recent Leave Requests</h3>
                <a href="{{ route('employee.leaves.index') }}" class="text-sm text-[#1E3A8A] hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[#64748B] text-xs uppercase tracking-wider">
                            <th class="text-left px-3 py-2 font-semibold">Type</th>
                            <th class="text-left px-3 py-2 font-semibold">Dates</th>
                            <th class="text-left px-3 py-2 font-semibold">Days</th>
                            <th class="text-left px-3 py-2 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($recentLeaves as $leave)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-3 py-3">{{ $leave->leaveType->name ?? 'N/A' }}</td>
                                <td class="px-3 py-3 text-[#64748B]">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('M d') }}</td>
                                <td class="px-3 py-3">{{ $leave->days }}</td>
                                <td class="px-3 py-3">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'approved' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            'cancelled' => 'bg-gray-100 text-gray-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$leave->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($leave->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-8 text-center text-[#64748B]">No leave requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-[#1E3A8A]">Recent Payroll</h3>
                <a href="{{ route('employee.payslips.index') }}" class="text-sm text-[#1E3A8A] hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[#64748B] text-xs uppercase tracking-wider">
                            <th class="text-left px-3 py-2 font-semibold">Period</th>
                            <th class="text-left px-3 py-2 font-semibold">Basic</th>
                            <th class="text-left px-3 py-2 font-semibold">Net Pay</th>
                            <th class="text-left px-3 py-2 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($recentPayroll as $payslip)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-3 py-3">{{ $payslip->pay_period }}</td>
                                <td class="px-3 py-3 text-[#64748B]">${{ number_format($payslip->basic_salary, 2) }}</td>
                                <td class="px-3 py-3 font-semibold text-green-600">${{ number_format($payslip->net_pay, 2) }}</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $payslip->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($payslip->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-8 text-center text-[#64748B]">No payroll records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
