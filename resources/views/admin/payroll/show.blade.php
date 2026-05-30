@extends('layouts.app')

@section('title', 'Payroll Details')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Payroll Details</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.payroll.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                Back to Payroll
            </a>
            <a href="{{ route('admin.payroll.download', $payroll->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Pay Breakdown</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Basic Salary</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">₦{{ number_format($payroll->basic_salary, 2) }}</span>
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Allowances</p>
                        <div class="flex items-center justify-between py-1.5 pl-4">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Housing (15%)</span>
                            <span class="text-sm text-gray-900 dark:text-white">₦{{ number_format($payroll->basic_salary * 0.15, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-1.5 pl-4">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Transport (5%)</span>
                            <span class="text-sm text-gray-900 dark:text-white">₦{{ number_format($payroll->basic_salary * 0.05, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700 font-medium">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Total Allowances</span>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">₦{{ number_format($payroll->allowances, 2) }}</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deductions</p>
                        <div class="flex items-center justify-between py-1.5 pl-4">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Health Insurance</span>
                            <span class="text-sm text-gray-900 dark:text-white">₦{{ number_format(($payroll->deductions ?? 0) * 0.2, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between py-1.5 pl-4">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Pension (7%)</span>
                            <span class="text-sm text-gray-900 dark:text-white">₦{{ number_format($payroll->basic_salary * 0.07, 2) }}</span>
                        </div>
                        @php $absentDays = ($payroll->working_days ?? 22) - ($payroll->present_days ?? 22); @endphp
                        @if ($absentDays > 0)
                            @php $absentDeduction = min($payroll->basic_salary * 0.02 * $absentDays, $payroll->deductions * 0.1); @endphp
                            <div class="flex items-center justify-between py-1.5 pl-4">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Absent Days ({{ $absentDays }})</span>
                                <span class="text-sm text-gray-900 dark:text-white">₦{{ number_format($absentDeduction, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700 font-medium">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Total Deductions</span>
                            <span class="text-sm font-semibold text-red-600">₦{{ number_format($payroll->deductions, 2) }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Tax</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">₦{{ number_format($payroll->tax, 2) }}</span>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t-2 border-gray-200 dark:border-gray-600">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-bold text-gray-900 dark:text-white">Net Pay</span>
                        <span class="text-lg font-bold text-blue-900 dark:text-blue-400">₦{{ number_format($payroll->net_pay, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Employee Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Name</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $employee->user_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Employee ID</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $employee->employee_id }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Department</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $employee->department }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Pay Period</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $payroll->pay_period }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Attendance</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Working Days</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $payroll->working_days ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Present Days</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $payroll->present_days ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Absent Days</span>
                        <span class="text-sm font-medium text-red-600">{{ ($payroll->working_days ?? 0) - ($payroll->present_days ?? 0) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Status</h3>
                @php
                    $badgeColors = [
                        'draft' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                        'approved' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
                        'paid' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                    ];
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $badgeColors[$payroll->status] ?? 'bg-gray-100' }}">
                    {{ ucfirst($payroll->status) }}
                </span>
                @if ($payroll->status !== 'paid')
                    <form x-data="formHandler()" @submit.prevent="submit($event)" action="{{ route('admin.payroll.update-status', $payroll->id) }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <p x-show="success" x-text="success" class="text-green-600 text-sm"></p>
                        <p x-show="error" x-text="error" class="text-red-500 text-sm"></p>
                        <div class="space-y-1">
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Update Status</label>
                            <select name="status" id="status" class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                                <option value="draft" {{ $payroll->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="approved" {{ $payroll->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="paid" {{ $payroll->status === 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <button type="submit" :disabled="loading" class="w-full px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors disabled:opacity-50">
                            <span x-show="!loading">Update Status</span>
                            <span x-show="loading">Updating...</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
