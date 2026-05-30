@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Employees</h1>
        <a href="{{ route('admin.employees.create') }}" class="inline-flex items-center px-4 py-2 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">+ Create Employee</a>
    </div>

    <x-alert/>

    <form method="GET" action="{{ route('admin.employees.index') }}" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or ID..." class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
        </div>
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
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
        </select>
        <button type="submit" class="px-4 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">Filter</button>
        <a href="{{ route('admin.employees.index') }}" class="px-4 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Reset</a>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Employee ID</th>
                        <th class="text-left px-6 py-4 font-semibold">Name</th>
                        <th class="text-left px-6 py-4 font-semibold">Email</th>
                        <th class="text-left px-6 py-4 font-semibold">Department</th>
                        <th class="text-left px-6 py-4 font-semibold">Position</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                        <th class="text-left px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($employees as $employee)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-[#1E3A8A]">{{ $employee->employee_id }}</td>
                        <td class="px-6 py-4">{{ $employee->user->name ?? $employee->name }}</td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $employee->user->email ?? $employee->email }}</td>
                        <td class="px-6 py-4">{{ $employee->department }}</td>
                        <td class="px-6 py-4">{{ $employee->position }}</td>
                        <td class="px-6 py-4">
                            @php
                                $status = $employee->status ?? ($employee->user?->is_active ? 'active' : 'inactive');
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $status == 'active' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $status == 'inactive' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $status == 'terminated' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.employees.show', $employee) }}" class="px-3 py-1.5 text-xs font-medium text-[#1E3A8A] bg-[#1E3A8A]/5 rounded-lg hover:bg-[#1E3A8A]/10 transition-colors">Show</a>
                                <a href="{{ route('admin.employees.edit', $employee) }}" class="px-3 py-1.5 text-xs font-medium text-[#64748B] bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Edit</a>
                                <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('admin.employees.destroy', $employee) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" @click="if(!confirm('Are you sure?')) $event.preventDefault()" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#64748B]">No employees found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($employees instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $employees->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
