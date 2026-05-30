@extends('layouts.app')

@section('title', 'My Leaves')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">My Leaves</h1>
        <a href="{{ route('employee.leaves.create') }}" class="inline-flex items-center px-4 py-2 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">+ Create Leave</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse ($leaveBalances as $balance)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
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

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Type</th>
                        <th class="text-left px-6 py-4 font-semibold">Start Date</th>
                        <th class="text-left px-6 py-4 font-semibold">End Date</th>
                        <th class="text-left px-6 py-4 font-semibold">Days</th>
                        <th class="text-left px-6 py-4 font-semibold">Reason</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                        <th class="text-left px-6 py-4 font-semibold">Applied Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($leaves as $leave)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-[#1E3A8A]">{{ $leave->leaveType->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-[#64748B]">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-[#64748B]">{{ \Carbon\Carbon::parse($leave->end_date)->format('M d, Y') }}</td>
                            <td class="px-6 py-4">{{ $leave->days }}</td>
                            <td class="px-6 py-4 text-[#64748B] max-w-[200px] truncate">{{ $leave->reason ?? '-' }}</td>
                            <td class="px-6 py-4">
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
                            <td class="px-6 py-4 text-[#64748B]">{{ $leave->created_at ? $leave->created_at->format('M d, Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-[#64748B]">No leave requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($leaves instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $leaves->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
