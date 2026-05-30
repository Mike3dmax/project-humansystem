@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Reports</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('admin.reports.employees') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-[#1E3A8A]/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-[#1E3A8A]/20 transition-colors">
                <svg class="w-6 h-6 text-[#1E3A8A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-[#1E3A8A] mb-1">Employee Report</h3>
            <p class="text-sm text-[#64748B]">View employee data and statistics</p>
        </a>

        <a href="{{ route('admin.reports.attendance') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-[#1E3A8A]/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-[#1E3A8A]/20 transition-colors">
                <svg class="w-6 h-6 text-[#1E3A8A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-[#1E3A8A] mb-1">Attendance Report</h3>
            <p class="text-sm text-[#64748B]">View attendance records and trends</p>
        </a>

        <a href="{{ route('admin.reports.leaves') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-[#1E3A8A]/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-[#1E3A8A]/20 transition-colors">
                <svg class="w-6 h-6 text-[#1E3A8A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-[#1E3A8A] mb-1">Leaves Report</h3>
            <p class="text-sm text-[#64748B]">View employee leave records</p>
        </a>

        <a href="{{ route('admin.reports.payroll') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-[#1E3A8A]/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-[#1E3A8A]/20 transition-colors">
                <svg class="w-6 h-6 text-[#1E3A8A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-[#1E3A8A] mb-1">Payroll Report</h3>
            <p class="text-sm text-[#64748B]">View payroll and salary data</p>
        </a>
    </div>
</div>
@endsection
