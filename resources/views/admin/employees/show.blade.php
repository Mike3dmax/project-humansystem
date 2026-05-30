@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Employee Details</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.employees.edit', $employee) }}" class="px-4 py-2 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">Edit Employee</a>
            <a href="{{ route('admin.employees.index') }}" class="text-sm text-[#64748B] hover:text-[#1E3A8A] transition-colors">&larr; Back</a>
        </div>
    </div>

    <x-alert/>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Full Name</p>
                <p class="text-sm font-medium text-[#1E3A8A] mt-1">{{ $user->name ?? $employee->name }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Email</p>
                <p class="text-sm text-gray-700 mt-1">{{ $user->email ?? $employee->email }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Employee ID</p>
                <p class="text-sm font-mono text-gray-700 mt-1">{{ $employee->employee_id }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Department</p>
                <p class="text-sm text-gray-700 mt-1">{{ $employee->department }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Position</p>
                <p class="text-sm text-gray-700 mt-1">{{ $employee->position }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Hire Date</p>
                <p class="text-sm text-gray-700 mt-1">{{ $employee->hire_date }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Salary</p>
                <p class="text-sm text-gray-700 mt-1">{{ $employee->salary ? 'RM '.number_format($employee->salary, 2) : '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Phone</p>
                <p class="text-sm text-gray-700 mt-1">{{ $employee->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Status</p>
                <p class="mt-1">
                    @php $status = $employee->status ?? ($user->is_active ? 'active' : 'inactive'); @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $status == 'active' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $status == 'inactive' ? 'bg-gray-100 text-gray-800' : '' }}
                        {{ $status == 'terminated' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($status) }}
                    </span>
                </p>
            </div>
        </div>
        @if ($employee->address)
        <div class="mt-6 pt-6 border-t border-gray-200">
            <p class="text-xs text-[#64748B] uppercase tracking-wider font-medium">Address</p>
            <p class="text-sm text-gray-700 mt-1">{{ $employee->address }}</p>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex">
                <button type="button" data-tab="attendance" class="tab-btn px-6 py-3 text-sm font-medium text-[#1E3A8A] border-b-2 border-[#1E3A8A] transition-colors">Attendance History</button>
                <button type="button" data-tab="leave" class="tab-btn px-6 py-3 text-sm font-medium text-[#64748B] border-b-2 border-transparent hover:text-[#1E3A8A] transition-colors">Leave History</button>
                <button type="button" data-tab="payroll" class="tab-btn px-6 py-3 text-sm font-medium text-[#64748B] border-b-2 border-transparent hover:text-[#1E3A8A] transition-colors">Payroll History</button>
            </nav>
        </div>

        <div id="tab-attendance" class="tab-content p-6">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-4 py-3 font-semibold">Date</th>
                        <th class="text-left px-4 py-3 font-semibold">Check In</th>
                        <th class="text-left px-4 py-3 font-semibold">Check Out</th>
                        <th class="text-left px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($attendanceRecords ?? [] as $record)
                    <tr>
                        <td class="px-4 py-3">{{ $record->date }}</td>
                        <td class="px-4 py-3">{{ $record->check_in ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $record->check_out ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $record->status == 'present' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $record->status == 'late' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $record->status == 'absent' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $record->status == 'half_day' ? 'bg-orange-100 text-orange-800' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $record->status)) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-[#64748B]">No attendance records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="tab-leave" class="tab-content p-6 hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-4 py-3 font-semibold">Type</th>
                        <th class="text-left px-4 py-3 font-semibold">From</th>
                        <th class="text-left px-4 py-3 font-semibold">To</th>
                        <th class="text-left px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($leaveRecords ?? [] as $record)
                    <tr>
                        <td class="px-4 py-3">{{ $record->type }}</td>
                        <td class="px-4 py-3">{{ $record->start_date }}</td>
                        <td class="px-4 py-3">{{ $record->end_date }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $record->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $record->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $record->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-[#64748B]">No leave records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="tab-payroll" class="tab-content p-6 hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-4 py-3 font-semibold">Period</th>
                        <th class="text-left px-4 py-3 font-semibold">Gross Pay</th>
                        <th class="text-left px-4 py-3 font-semibold">Deductions</th>
                        <th class="text-left px-4 py-3 font-semibold">Net Pay</th>
                        <th class="text-left px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($payrollRecords ?? [] as $record)
                    <tr>
                        <td class="px-4 py-3">{{ $record->period }}</td>
                        <td class="px-4 py-3">RM {{ number_format($record->gross_pay, 2) }}</td>
                        <td class="px-4 py-3">RM {{ number_format($record->deductions, 2) }}</td>
                        <td class="px-4 py-3">RM {{ number_format($record->net_pay, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $record->status == 'paid' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $record->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-[#64748B]">No payroll records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('text-[#1E3A8A]', 'border-[#1E3A8A]');
                b.classList.add('text-[#64748B]', 'border-transparent');
            });
            this.classList.remove('text-[#64748B]', 'border-transparent');
            this.classList.add('text-[#1E3A8A]', 'border-[#1E3A8A]');
            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            document.getElementById('tab-' + this.dataset.tab).classList.remove('hidden');
        });
    });
</script>
@endpush
@endsection
