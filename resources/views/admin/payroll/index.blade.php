@extends('layouts.app')

@section('title', 'Payroll')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Payroll</h1>
        <a href="{{ route('admin.payroll.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Generate Payroll
        </a>
    </div>

    <form method="GET" action="{{ route('admin.payroll.index') }}" class="flex items-end gap-4">
        <div class="space-y-1">
            <label for="pay_period" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pay Period</label>
            <select name="pay_period" id="pay_period" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                <option value="">All Periods</option>
                @foreach ($payPeriods as $period)
                    <option value="{{ $period->pay_period }}" {{ ($payPeriod ?? '') === $period->pay_period ? 'selected' : '' }}>
                        {{ $period->pay_period }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
            Filter
        </button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card title="Total Payroll This Period" value="₦{{ number_format($summary[0]->total_net_pay ?? 0, 2) }}" color="blue" icon='<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
        <x-stat-card title="Employees This Period" value="{{ $summary[0]->total_employees ?? 0 }}" color="green" icon='<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' />
        <x-stat-card title="Total Tax This Period" value="₦{{ number_format($summary[0]->total_tax ?? 0, 2) }}" color="purple" icon='<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z"/></svg>' />
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 dark:text-gray-400 uppercase bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">Employee Name</th>
                        <th scope="col" class="px-6 py-3">Employee ID</th>
                        <th scope="col" class="px-6 py-3">Department</th>
                        <th scope="col" class="px-6 py-3">Basic Salary</th>
                        <th scope="col" class="px-6 py-3">Allowances</th>
                        <th scope="col" class="px-6 py-3">Deductions</th>
                        <th scope="col" class="px-6 py-3">Tax</th>
                        <th scope="col" class="px-6 py-3">Net Pay</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payrolls as $payroll)
                        <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $payroll->user_name }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $payroll->employee_id_number }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $payroll->department }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">₦{{ number_format($payroll->basic_salary, 2) }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">₦{{ number_format($payroll->allowances, 2) }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">₦{{ number_format($payroll->deductions, 2) }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">₦{{ number_format($payroll->tax, 2) }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">₦{{ number_format($payroll->net_pay, 2) }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $badgeColors = [
                                        'draft' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                        'approved' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
                                        'paid' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeColors[$payroll->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.payroll.show', $payroll->id) }}" class="px-3 py-1.5 rounded-lg bg-blue-900 text-white text-xs font-medium hover:bg-blue-800 transition-colors">View</a>
                                    <a href="{{ route('admin.payroll.download', $payroll->id) }}" class="px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">PDF</a>
                                    @if ($payroll->status === 'draft')
                                        <form x-data="formHandler()" @submit.prevent="submit($event)" action="{{ route('admin.payroll.update-status', $payroll->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <p x-show="success" x-text="success" class="text-green-600 text-xs mb-1"></p>
                                            <p x-show="error" x-text="error" class="text-red-500 text-xs mb-1"></p>
                                            <button type="submit" :disabled="loading" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-500 transition-colors">
                                                <span x-show="!loading">Approve</span>
                                                <span x-show="loading">Processing...</span>
                                            </button>
                                        </form>
                                    @endif
                                    @if ($payroll->status === 'approved')
                                        <form x-data="formHandler()" @submit.prevent="submit($event)" action="{{ route('admin.payroll.update-status', $payroll->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="paid">
                                            <p x-show="success" x-text="success" class="text-green-600 text-xs mb-1"></p>
                                            <p x-show="error" x-text="error" class="text-red-500 text-xs mb-1"></p>
                                            <button type="submit" :disabled="loading" class="px-3 py-1.5 rounded-lg bg-green-600 text-white text-xs font-medium hover:bg-green-500 transition-colors">
                                                <span x-show="!loading">Pay</span>
                                                <span x-show="loading">Processing...</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                            <td colspan="10" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No payroll records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
