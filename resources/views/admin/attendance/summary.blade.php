@extends('layouts.app')

@section('title', 'Attendance Summary')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Attendance Summary</h1>
        <a href="{{ route('admin.attendance.index') }}" class="text-sm text-[#64748B] hover:text-[#1E3A8A] transition-colors">&larr; Back to Attendance</a>
    </div>

    <x-alert/>

    <form method="GET" action="{{ route('admin.attendance.summary') }}" class="flex flex-wrap gap-4">
        <select name="year" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            @for ($y = now()->year; $y >= now()->year - 5; $y--)
            <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <select name="month" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            @foreach (range(1, 12) as $m)
            <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">View</button>
        <a href="{{ route('admin.attendance.summary') }}" class="px-4 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Reset</a>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Employee</th>
                        <th class="text-left px-6 py-4 font-semibold">Employee ID</th>
                        <th class="text-left px-6 py-4 font-semibold">Department</th>
                        <th class="text-center px-6 py-4 font-semibold">Total Days</th>
                        <th class="text-center px-6 py-4 font-semibold">Present</th>
                        <th class="text-center px-6 py-4 font-semibold">Late</th>
                        <th class="text-center px-6 py-4 font-semibold">Absent</th>
                        <th class="text-center px-6 py-4 font-semibold">Half Day</th>
                        <th class="text-center px-6 py-4 font-semibold">Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($summary as $row)
                    @php
                        $total = $row->total_days;
                        $rate = $total > 0 ? round(($row->present / $total) * 100, 1) : 0;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-[#1E3A8A]">{{ $row->name }}</td>
                        <td class="px-6 py-4 font-mono text-[#64748B]">{{ $row->employee_id }}</td>
                        <td class="px-6 py-4">{{ $row->department }}</td>
                        <td class="px-6 py-4 text-center font-medium">{{ $total }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-green-700 font-medium">{{ $row->present }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-yellow-700 font-medium">{{ $row->late }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-red-700 font-medium">{{ $row->absent }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-orange-700 font-medium">{{ $row->half_day }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $rate >= 90 ? 'bg-green-500' : ($rate >= 75 ? 'bg-yellow-500' : 'bg-red-500') }}" style="width: {{ $rate }}%"></div>
                                </div>
                                <span class="text-xs font-medium text-[#64748B]">{{ $rate }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-[#64748B]">No attendance data available for this period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
