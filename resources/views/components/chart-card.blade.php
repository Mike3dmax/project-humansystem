@props(['title', 'id'])

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">{{ $title }}</h3>
    <canvas id="{{ $id }}" class="w-full" style="max-height: 300px;"></canvas>
</div>
