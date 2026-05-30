@extends('layouts.app')

@section('title', 'My Pay Slips')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">My Pay Slips</h1>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Pay Period</th>
                        <th class="text-left px-6 py-4 font-semibold">Basic Salary</th>
                        <th class="text-left px-6 py-4 font-semibold">Allowances</th>
                        <th class="text-left px-6 py-4 font-semibold">Deductions</th>
                        <th class="text-left px-6 py-4 font-semibold">Tax</th>
                        <th class="text-left px-6 py-4 font-semibold">Net Pay</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                        <th class="text-left px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($payslips as $payslip)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-[#1E3A8A]">{{ $payslip->pay_period }}</td>
                            <td class="px-6 py-4 text-[#64748B]">${{ number_format($payslip->basic_salary, 2) }}</td>
                            <td class="px-6 py-4 text-[#64748B]">${{ number_format($payslip->allowances, 2) }}</td>
                            <td class="px-6 py-4 text-[#64748B]">${{ number_format($payslip->deductions, 2) }}</td>
                            <td class="px-6 py-4 text-[#64748B]">${{ number_format($payslip->tax, 2) }}</td>
                            <td class="px-6 py-4 font-bold text-green-600">${{ number_format($payslip->net_pay, 2) }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'paid' => 'bg-green-100 text-green-800',
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'processing' => 'bg-blue-100 text-blue-800',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$payslip->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($payslip->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('employee.payslips.view', $payslip) }}" target="_blank" class="px-3 py-1.5 text-xs font-medium text-[#1E3A8A] bg-[#1E3A8A]/5 rounded-lg hover:bg-[#1E3A8A]/10 transition-colors">View</a>
                                    <a href="{{ route('employee.payslips.download', $payslip) }}" class="px-3 py-1.5 text-xs font-medium text-[#64748B] bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Download</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-[#64748B]">No pay slips found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payslips instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $payslips->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
