@extends('layouts.app')

@section('title', 'Generate Payroll')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Generate Payroll</h1>
        <a href="{{ route('admin.payroll.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Payroll
        </a>
    </div>

    <x-alert type="warning" message="Generating payroll will create or overwrite payroll records for the selected period. Ensure all attendance data is finalized before proceeding." />

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form x-data="formHandler()" @submit.prevent="submit($event)" action="{{ route('admin.payroll.generate') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-1">
                <label for="pay_period" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pay Period</label>
                <input type="month" name="pay_period" id="pay_period" value="{{ old('pay_period', $payPeriod) }}"
                       :class="{'border-red-500': errors.pay_period}"
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-900">
                <p x-show="errors.pay_period" x-text="errors.pay_period" class="text-red-500 text-xs mt-1"></p>
            </div>

            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    <div>
                        <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Important Note</p>
                        <p class="text-sm text-yellow-700 dark:text-yellow-300 mt-1">
                            If payroll records already exist for the selected period, they may be overwritten or duplicated depending on the configuration. Please verify before proceeding.
                        </p>
                    </div>
                </div>
            </div>

            <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
            <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>

            <div class="flex justify-end">
                <button type="submit" :disabled="loading" class="px-6 py-2.5 rounded-lg bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition-colors">
                    <span x-show="!loading">Generate Payroll</span>
                    <span x-show="loading">Processing...</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
