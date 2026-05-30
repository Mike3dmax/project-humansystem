@extends('layouts.app')

@section('title', 'Leave Management')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Leave Management</h1>
        <a href="{{ route('admin.leaves.calendar') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Leave Calendar
        </a>
    </div>

    <div class="flex items-center gap-2 border-b border-gray-200 dark:border-gray-700 pb-4">
        @php $currentStatus = request('status'); @endphp
        @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
            <a href="{{ $val ? route('admin.leaves.index', ['status' => $val]) : route('admin.leaves.index') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                       {{ ($currentStatus ?: '') === $val ? 'bg-blue-900 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 dark:text-gray-400 uppercase bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">Employee Name</th>
                        <th scope="col" class="px-6 py-3">Employee ID</th>
                        <th scope="col" class="px-6 py-3">Department</th>
                        <th scope="col" class="px-6 py-3">Leave Type</th>
                        <th scope="col" class="px-6 py-3">Start Date</th>
                        <th scope="col" class="px-6 py-3">End Date</th>
                        <th scope="col" class="px-6 py-3">Days</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaves as $leave)
                        <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $leave->user_name }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $leave->employee_id_number }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $leave->department }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $leave->leave_type_name }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $leave->start_date }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $leave->end_date }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $leave->total_days }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                                        'approved' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                        'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                    ];
                                    $color = $statusColors[$leave->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($leave->status === 'pending')
                                    <div class="flex items-center justify-end gap-2">
                                        <form x-data="formHandler()" @submit.prevent="submit($event)" action="{{ route('admin.leaves.approve', $leave->id) }}" method="POST" class="inline">
                                            @csrf
                                            <p x-show="success" x-text="success" class="text-green-600 text-xs mb-1"></p>
                                            <p x-show="error" x-text="error" class="text-red-500 text-xs mb-1"></p>
                                            <button type="submit" :disabled="loading" class="px-3 py-1.5 rounded-lg bg-green-600 text-white text-xs font-medium hover:bg-green-500 transition-colors">
                                                <span x-show="!loading">Approve</span>
                                                <span x-show="loading">Processing...</span>
                                            </button>
                                        </form>
                                        <button type="button" @click="window.dispatchEvent(new CustomEvent('open-modal-reject-{{ $leave->id }}'))" class="px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-medium hover:bg-red-500 transition-colors">
                                            Reject
                                        </button>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-500 dark:text-gray-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No leave requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach ($leaves as $leave)
    @if ($leave->status === 'pending')
        <x-modal id="reject-{{ $leave->id }}" title="Reject Leave Request">
            <form x-data="formHandler()" @submit.prevent="submit($event)" action="{{ route('admin.leaves.reject', $leave->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Rejecting leave for <strong>{{ $leave->user_name }}</strong> ({{ $leave->leave_type_name }})
                    </p>
                </div>
                <div class="space-y-1">
                    <label for="notes-{{ $leave->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rejection Notes</label>
                    <textarea name="notes" id="notes-{{ $leave->id }}" rows="3" :class="{'border-red-500': errors.notes}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="Optional notes..."></textarea>
                    <p x-show="errors.notes" x-text="errors.notes" class="text-red-500 text-xs mt-1"></p>
                </div>
                <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
                <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="window.dispatchEvent(new CustomEvent('close-modal-reject-{{ $leave->id }}'))" class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" :disabled="loading" class="px-4 py-2 rounded-lg text-sm font-medium bg-red-600 text-white hover:bg-red-500 transition-colors">
                        <span x-show="!loading">Confirm Reject</span>
                        <span x-show="loading">Processing...</span>
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
@endforeach
@endsection
