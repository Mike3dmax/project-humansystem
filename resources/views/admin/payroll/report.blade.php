@extends('layouts.app')

@section('title', 'Payroll Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Payroll Report</h1>
        <a href="{{ route('admin.payroll.bulk-download', ['pay_period' => $payPeriod]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Download PDF
        </a>
    </div>

    <form method="GET" action="{{ route('admin.payroll.report') }}" class="flex items-end gap-4">
        <div class="space-y-1">
            <label for="month" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Month</label>
            <select name="month" id="month" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                @foreach (range(1, 12) as $m)
                    <option value="{{ $m }}" {{ (int) $month === $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1">
            <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Year</label>
            <select name="year" id="year" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                @foreach (range(now()->year - 5, now()->year + 1) as $y)
                    <option value="{{ $y }}" {{ (int) $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
            View Report
        </button>
    </form>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 dark:text-gray-400 uppercase bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">Employee</th>
                        <th scope="col" class="px-6 py-3">Employee ID</th>
                        <th scope="col" class="px-6 py-3">Department</th>
                        <th scope="col" class="px-6 py-3">Basic</th>
                        <th scope="col" class="px-6 py-3">Allowances</th>
                        <th scope="col" class="px-6 py-3">Deductions</th>
                        <th scope="col" class="px-6 py-3">Tax</th>
                        <th scope="col" class="px-6 py-3">Net Pay</th>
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
                        </tr>
                    @empty
                        <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No payroll records found for {{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if (count($payrolls) > 0)
                    <tfoot class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="row" colspan="3" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white text-right">Totals</th>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">₦{{ number_format(collect($payrolls)->sum('basic_salary'), 2) }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">₦{{ number_format(collect($payrolls)->sum('allowances'), 2) }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">₦{{ number_format(collect($payrolls)->sum('deductions'), 2) }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">₦{{ number_format(collect($payrolls)->sum('tax'), 2) }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-blue-900 dark:text-blue-400">₦{{ number_format(collect($payrolls)->sum('net_pay'), 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
