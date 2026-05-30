@props(['title', 'value', 'icon', 'color' => 'blue', 'trend' => null])

@php
$colors = [
    'blue' => 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400',
    'green' => 'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400',
    'yellow' => 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400',
    'red' => 'bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400',
    'purple' => 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400',
    'indigo' => 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400',
];
@endphp

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $value }}</p>
            @if ($trend)
                <p class="text-xs {{ $trend > 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
                    {{ $trend > 0 ? '+' : '' }}{{ $trend }}% from last month
                </p>
            @endif
        </div>
        <div class="p-3 rounded-lg {{ $colors[$color] ?? $colors['blue'] }}">
            {!! $icon !!}
        </div>
    </div>
</div>
