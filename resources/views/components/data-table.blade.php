@props(['headers' => [], 'rows' => [], 'actions' => true, 'actionRoute' => null, 'actionParam' => 'id'])

<div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-xs text-gray-700 dark:text-gray-400 uppercase bg-gray-50 dark:bg-gray-700">
            <tr>
                @foreach ($headers as $header)
                    <th scope="col" class="px-6 py-3">{{ $header }}</th>
                @endforeach
                @if ($actions)
                    <th scope="col" class="px-6 py-3 text-right">Actions</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                    @foreach ($headers as $key => $header)
                        <td class="px-6 py-4">{{ $row[$key] ?? $row->$key ?? '-' }}</td>
                    @endforeach
                    @if ($actions)
                        <td class="px-6 py-4 text-right space-x-2">
                            {{ $actions }}
                        </td>
                    @endif
                </tr>
            @empty
                <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}" class="px-6 py-12 text-center text-gray-500">
                        No records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
