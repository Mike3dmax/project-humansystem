@extends('layouts.app')

@section('title', 'Apply for Leave')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Apply for Leave</h1>
        <a href="{{ route('employee.leaves.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">Back to My Leaves</a>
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

    <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('employee.leaves.store') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        @csrf

        <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
        <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="leave_type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Leave Type</label>
                <select id="leave_type_id" name="leave_type_id" :class="{'border-red-500': errors.leave_type_id}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                    <option value="">Select Leave Type</option>
                    @foreach ($leaveTypes as $type)
                        <option value="{{ $type->id }}" {{ old('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
                <p x-show="errors.leave_type_id" x-text="errors.leave_type_id" class="text-xs text-red-500 mt-1"></p>
                @error('leave_type_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Start Date</label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" :class="{'border-red-500': errors.start_date}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                <p x-show="errors.start_date" x-text="errors.start_date" class="text-xs text-red-500 mt-1"></p>
                @error('start_date')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">End Date</label>
                <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" :class="{'border-red-500': errors.end_date}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                <p x-show="errors.end_date" x-text="errors.end_date" class="text-xs text-red-500 mt-1"></p>
                @error('end_date')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason</label>
                <textarea id="reason" name="reason" rows="4" :class="{'border-red-500': errors.reason}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200 resize-none">{{ old('reason') }}</textarea>
                <p x-show="errors.reason" x-text="errors.reason" class="text-xs text-red-500 mt-1"></p>
                @error('reason')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" :disabled="loading" class="px-6 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
                <span x-show="!loading">Submit Leave Request</span>
                <span x-show="loading">Processing...</span>
            </button>
        </div>
    </form>
</div>
@endsection
