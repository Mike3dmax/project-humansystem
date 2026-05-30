@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Attendance</h1>
        <a href="{{ route('admin.attendance.summary') }}" class="text-sm text-[#1E3A8A] font-medium hover:underline">View Summary &rarr;</a>
    </div>

    <x-alert/>

    <form method="GET" action="{{ route('admin.attendance.index') }}" class="flex flex-wrap gap-4">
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
        <select name="department" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            <option value="">All Departments</option>
            <option value="Engineering" {{ request('department') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
            <option value="Marketing" {{ request('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
            <option value="Sales" {{ request('department') == 'Sales' ? 'selected' : '' }}>Sales</option>
            <option value="HR" {{ request('department') == 'HR' ? 'selected' : '' }}>HR</option>
            <option value="Finance" {{ request('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
            <option value="Operations" {{ request('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
        </select>
        <select name="status" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            <option value="">All Statuses</option>
            <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
            <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
            <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
            <option value="half_day" {{ request('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
        </select>
        <button type="submit" class="px-4 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">Filter</button>
        <a href="{{ route('admin.attendance.index') }}" class="px-4 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Reset</a>
    </form>

    @php
        $presentCount = $attendanceRecords->filter(fn($r) => $r->status == 'present')->count();
        $lateCount = $attendanceRecords->filter(fn($r) => $r->status == 'late')->count();
        $absentCount = $attendanceRecords->filter(fn($r) => $r->status == 'absent')->count();
        $workingDays = $attendanceRecords->pluck('date')->unique()->count();
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <x-stat-card title="Present" value="{{ $presentCount }}" color="green"/>
        <x-stat-card title="Late" value="{{ $lateCount }}" color="yellow"/>
        <x-stat-card title="Absent" value="{{ $absentCount }}" color="red"/>
        <x-stat-card title="Working Days" value="{{ $workingDays }}" color="blue"/>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Date</th>
                        <th class="text-left px-6 py-4 font-semibold">Employee</th>
                        <th class="text-left px-6 py-4 font-semibold">Employee ID</th>
                        <th class="text-left px-6 py-4 font-semibold">Department</th>
                        <th class="text-left px-6 py-4 font-semibold">Check In</th>
                        <th class="text-left px-6 py-4 font-semibold">Check Out</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                        <th class="text-left px-6 py-4 font-semibold">Notes</th>
                        <th class="text-left px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($attendanceRecords as $record)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">{{ $record->date }}</td>
                        <td class="px-6 py-4 font-medium text-[#1E3A8A]">{{ $record->employee->user->name ?? $record->employee->name }}</td>
                        <td class="px-6 py-4 font-mono text-[#64748B]">{{ $record->employee->employee_id }}</td>
                        <td class="px-6 py-4">{{ $record->employee->department }}</td>
                        <td class="px-6 py-4">{{ $record->check_in ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $record->check_out ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $record->status == 'present' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $record->status == 'late' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $record->status == 'absent' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $record->status == 'half_day' ? 'bg-orange-100 text-orange-800' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-[#64748B] max-w-[120px] truncate">{{ $record->notes ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('admin.attendance.update', $record) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status" class="px-2 py-1.5 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                                    <option value="present" {{ $record->status == 'present' ? 'selected' : '' }}>Present</option>
                                    <option value="late" {{ $record->status == 'late' ? 'selected' : '' }}>Late</option>
                                    <option value="absent" {{ $record->status == 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="half_day" {{ $record->status == 'half_day' ? 'selected' : '' }}>Half Day</option>
                                </select>
                                <button type="submit" :disabled="loading" class="px-2 py-1.5 bg-[#1E3A8A] text-white text-xs rounded hover:bg-[#1E3A8A]/90 transition-colors">
                                    <span x-show="!loading">Update</span>
                                    <span x-show="loading">...</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-[#64748B]">No attendance records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($attendanceRecords instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $attendanceRecords->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
