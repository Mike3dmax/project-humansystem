@extends('layouts.app')

@section('title', 'Leave Calendar')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Leave Calendar</h1>
        <a href="{{ route('admin.leaves.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Leaves
        </a>
    </div>

    @php
        $now = now();
        $currentMonth = (int) request('month', $now->month);
        $currentYear = (int) request('year', $now->year);
        $monthName = \Carbon\Carbon::create($currentYear, $currentMonth, 1)->format('F Y');
        $daysInMonth = \Carbon\Carbon::create($currentYear, $currentMonth, 1)->daysInMonth;
        $startOfMonth = \Carbon\Carbon::create($currentYear, $currentMonth, 1);
        $startDayOfWeek = $startOfMonth->dayOfWeek;

        $prevMonth = $currentMonth === 1 ? 12 : $currentMonth - 1;
        $prevYear = $currentMonth === 1 ? $currentYear - 1 : $currentYear;
        $nextMonth = $currentMonth === 12 ? 1 : $currentMonth + 1;
        $nextYear = $currentMonth === 12 ? $currentYear + 1 : $currentYear;

        $byDate = [];
        foreach ($leaves as $leave) {
            $start = \Carbon\Carbon::parse($leave->start_date);
            $end = \Carbon\Carbon::parse($leave->end_date);
            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                $key = $d->format('Y-m-d');
                $byDate[$key][] = $leave;
            }
        }

        $colors = ['bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200', 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200', 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-200', 'bg-orange-100 text-orange-800 dark:bg-orange-900/40 dark:text-orange-200', 'bg-pink-100 text-pink-800 dark:bg-pink-900/40 dark:text-pink-200'];
        $colorIndex = 0;
        $usedColors = [];
        foreach ($leaves as $leave) {
            if (!isset($usedColors[$leave->leave_type_slug])) {
                $usedColors[$leave->leave_type_slug] = $colors[$colorIndex % count($colors)];
                $colorIndex++;
            }
        }
    @endphp

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $monthName }}</h3>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.leaves.calendar', ['month' => $prevMonth, 'year' => $prevYear]) }}" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <a href="{{ route('admin.leaves.calendar', ['month' => $now->month, 'year' => $now->year]) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-900 text-white hover:bg-blue-800 transition-colors">Today</a>
                <a href="{{ route('admin.leaves.calendar', ['month' => $nextMonth, 'year' => $nextYear]) }}" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-7 gap-px bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden">
            @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayName)
                <div class="bg-gray-50 dark:bg-gray-700 px-3 py-2 text-center text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                    {{ $dayName }}
                </div>
            @endforeach

            @for ($i = 0; $i < $startDayOfWeek; $i++)
                <div class="bg-white dark:bg-gray-800 min-h-[100px] p-2"></div>
            @endfor

            @for ($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $dateStr = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $day);
                    $dayLeaves = $byDate[$dateStr] ?? [];
                    $isToday = $dateStr === $now->format('Y-m-d');
                @endphp
                <div class="bg-white dark:bg-gray-800 min-h-[100px] p-2 {{ $isToday ? 'ring-2 ring-blue-900 ring-inset' : '' }}">
                    <div class="text-xs font-medium {{ $isToday ? 'text-blue-900 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300' }} mb-1">
                        {{ $day }}
                    </div>
                    <div class="space-y-1">
                        @foreach ($dayLeaves as $lv)
                            <div class="text-xs px-1.5 py-0.5 rounded {{ $usedColors[$lv->leave_type_slug] ?? 'bg-blue-100 text-blue-800' }} truncate" title="{{ $lv->user_name }} - {{ $lv->leave_type_name }}">
                                {{ $lv->user_name }} ({{ $lv->leave_type_name }})
                            </div>
                        @endforeach
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
@endsection
