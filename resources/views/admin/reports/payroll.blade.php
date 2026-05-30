@extends('layouts.app')

@section('title', 'Payroll Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Payroll Report</h1>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" class="inline-flex items-center px-4 py-2 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export PDF
        </a>
    </div>

    <form method="GET" action="{{ route('admin.reports.payroll') }}" class="flex flex-wrap gap-4">
        <select name="year" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            @for ($y = now()->year; $y >= now()->year - 5; $y--)
            <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <select name="month" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            <option value="">All Months</option>
            @foreach (range(1, 12) as $m)
            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">Filter</button>
        <a href="{{ route('admin.reports.payroll') }}" class="px-4 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Reset</a>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Employee</th>
                        <th class="text-left px-6 py-4 font-semibold">Department</th>
                        <th class="text-right px-6 py-4 font-semibold">Basic</th>
                        <th class="text-right px-6 py-4 font-semibold">Allowances</th>
                        <th class="text-right px-6 py-4 font-semibold">Deductions</th>
                        <th class="text-right px-6 py-4 font-semibold">Tax</th>
                        <th class="text-right px-6 py-4 font-semibold">Net Pay</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php $totals = ['basic' => 0, 'allowances' => 0, 'deductions' => 0, 'tax' => 0, 'net_pay' => 0]; @endphp
                    @forelse ($payrolls as $payroll)
                    @php
                        $totals['basic'] += $payroll->basic;
                        $totals['allowances'] += $payroll->allowances;
                        $totals['deductions'] += $payroll->deductions;
                        $totals['tax'] += $payroll->tax;
                        $totals['net_pay'] += $payroll->net_pay;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium">{{ $payroll->employee->user->name ?? $payroll->employee->name }}</td>
                        <td class="px-6 py-4">{{ $payroll->employee->department }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($payroll->basic, 2) }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($payroll->allowances, 2) }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($payroll->deductions, 2) }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($payroll->tax, 2) }}</td>
                        <td class="px-6 py-4 text-right font-semibold text-[#1E3A8A]">{{ number_format($payroll->net_pay, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#64748B]">No payroll records found.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if (count($payrolls) > 0)
                <tfoot class="bg-[#1E3A8A]/5">
                    <tr>
                        <td colspan="2" class="px-6 py-4 font-semibold text-[#1E3A8A]">Totals</td>
                        <td class="px-6 py-4 text-right font-semibold">{{ number_format($totals['basic'], 2) }}</td>
                        <td class="px-6 py-4 text-right font-semibold">{{ number_format($totals['allowances'], 2) }}</td>
                        <td class="px-6 py-4 text-right font-semibold">{{ number_format($totals['deductions'], 2) }}</td>
                        <td class="px-6 py-4 text-right font-semibold">{{ number_format($totals['tax'], 2) }}</td>
                        <td class="px-6 py-4 text-right font-semibold text-[#1E3A8A]">{{ number_format($totals['net_pay'], 2) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
