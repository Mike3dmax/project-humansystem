@extends('layouts.app')

@section('title', 'Employee Report')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Employee Report</h1>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" class="inline-flex items-center px-4 py-2 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export PDF
        </a>
    </div>

    <form method="GET" action="{{ route('admin.reports.employees') }}" class="flex flex-wrap gap-4">
        <select name="department" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
            <option value="">All Departments</option>
            <option value="Engineering" {{ request('department') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
            <option value="Marketing" {{ request('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
            <option value="Sales" {{ request('department') == 'Sales' ? 'selected' : '' }}>Sales</option>
            <option value="HR" {{ request('department') == 'HR' ? 'selected' : '' }}>HR</option>
            <option value="Finance" {{ request('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
            <option value="Operations" {{ request('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
        </select>
        <button type="submit" class="px-4 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">Filter</button>
        <a href="{{ route('admin.reports.employees') }}" class="px-4 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Reset</a>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Name</th>
                        <th class="text-left px-6 py-4 font-semibold">Email</th>
                        <th class="text-left px-6 py-4 font-semibold">Employee ID</th>
                        <th class="text-left px-6 py-4 font-semibold">Department</th>
                        <th class="text-left px-6 py-4 font-semibold">Position</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                        <th class="text-left px-6 py-4 font-semibold">Hire Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($employees as $employee)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium">{{ $employee->user->name ?? $employee->name }}</td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $employee->user->email ?? $employee->email }}</td>
                        <td class="px-6 py-4 font-medium text-[#1E3A8A]">{{ $employee->employee_id }}</td>
                        <td class="px-6 py-4">{{ $employee->department }}</td>
                        <td class="px-6 py-4">{{ $employee->position }}</td>
                        <td class="px-6 py-4">
                            @php $status = $employee->status ?? 'active'; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $status == 'active' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $status == 'inactive' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $status == 'terminated' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $employee->hire_date?->format('M d, Y') ?? ($employee->created_at?->format('M d, Y') ?? '-') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#64748B]">No employees found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
