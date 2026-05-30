@extends('layouts.app')

@section('title', 'Leaves Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Leaves Report</h1>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" class="inline-flex items-center px-4 py-2 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export PDF
        </a>
    </div>

    <form method="GET" action="{{ route('admin.reports.leaves') }}" class="flex flex-wrap gap-4">
        <select name="year" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            @for ($y = now()->year; $y >= now()->year - 5; $y--)
            <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <select name="status" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            <option value="">All Statuses</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <button type="submit" class="px-4 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">Filter</button>
        <a href="{{ route('admin.reports.leaves') }}" class="px-4 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Reset</a>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Employee Name</th>
                        <th class="text-left px-6 py-4 font-semibold">Leave Type</th>
                        <th class="text-left px-6 py-4 font-semibold">Start Date</th>
                        <th class="text-left px-6 py-4 font-semibold">End Date</th>
                        <th class="text-left px-6 py-4 font-semibold">Days</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($leaves as $leave)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium">{{ $leave->employee->user->name ?? $leave->employee->name }}</td>
                        <td class="px-6 py-4">{{ $leave->leave_type }}</td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $leave->start_date?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $leave->end_date?->format('M d, Y') }}</td>
                        <td class="px-6 py-4">{{ $leave->days ?? $leave->start_date?->diffInDays($leave->end_date) + 1 }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $leave->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $leave->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $leave->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($leave->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-[#64748B]">No leave records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
