@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Edit Employee</h1>
        <a href="{{ route('admin.employees.index') }}" class="text-sm text-[#64748B] hover:text-[#1E3A8A] transition-colors">&larr; Back to Employees</a>
    </div>

    <x-alert/>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl">
        <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('admin.employees.update', $employee) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
            <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-[#1E3A8A]">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? $employee->name) }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.name}">
                    <p x-show="errors.name" x-text="errors.name" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-[#1E3A8A]">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? $employee->email) }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.email}">
                    <p x-show="errors.email" x-text="errors.email" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-[#1E3A8A]">Password</label>
                    <input type="password" id="password" name="password"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.password}">
                    <p class="text-xs text-[#64748B] mt-1">Leave blank to keep current password</p>
                    <p x-show="errors.password" x-text="errors.password" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="employee_id" class="block text-sm font-medium text-[#1E3A8A]">Employee ID</label>
                    <input type="text" id="employee_id" name="employee_id" value="{{ old('employee_id', $employee->employee_id) }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.employee_id}">
                    <p x-show="errors.employee_id" x-text="errors.employee_id" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="department" class="block text-sm font-medium text-[#1E3A8A]">Department</label>
                    <select id="department" name="department" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.department}">
                        <option value="">Select Department</option>
                        <option value="Engineering" {{ old('department', $employee->department) == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                        <option value="Marketing" {{ old('department', $employee->department) == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="Sales" {{ old('department', $employee->department) == 'Sales' ? 'selected' : '' }}>Sales</option>
                        <option value="HR" {{ old('department', $employee->department) == 'HR' ? 'selected' : '' }}>HR</option>
                        <option value="Finance" {{ old('department', $employee->department) == 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Operations" {{ old('department', $employee->department) == 'Operations' ? 'selected' : '' }}>Operations</option>
                    </select>
                    <p x-show="errors.department" x-text="errors.department" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="position" class="block text-sm font-medium text-[#1E3A8A]">Position</label>
                    <input type="text" id="position" name="position" value="{{ old('position', $employee->position) }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.position}">
                    <p x-show="errors.position" x-text="errors.position" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="hire_date" class="block text-sm font-medium text-[#1E3A8A]">Hire Date</label>
                    <input type="date" id="hire_date" name="hire_date" value="{{ old('hire_date', $employee->hire_date) }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.hire_date}">
                    <p x-show="errors.hire_date" x-text="errors.hire_date" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="salary" class="block text-sm font-medium text-[#1E3A8A]">Salary</label>
                    <input type="number" step="0.01" id="salary" name="salary" value="{{ old('salary', $employee->salary) }}"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.salary}">
                    <p x-show="errors.salary" x-text="errors.salary" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label for="phone" class="block text-sm font-medium text-[#1E3A8A]">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                        :class="{'border-red-500': errors.phone}">
                    <p x-show="errors.phone" x-text="errors.phone" class="text-xs text-red-500 mt-1"></p>
                </div>
            </div>

            <div class="space-y-2">
                <label for="address" class="block text-sm font-medium text-[#1E3A8A]">Address</label>
                <textarea id="address" name="address" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none"
                    :class="{'border-red-500': errors.address}">{{ old('address', $employee->address) }}</textarea>
                <p x-show="errors.address" x-text="errors.address" class="text-xs text-red-500 mt-1"></p>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
                    class="w-4 h-4 text-[#1E3A8A] border-gray-300 rounded focus:ring-[#1E3A8A]">
                <label for="is_active" class="text-sm font-medium text-[#1E3A8A]">Active</label>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                <button type="submit" :disabled="loading" class="px-6 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
                    <span x-show="!loading">Update Employee</span>
                    <span x-show="loading">Processing...</span>
                </button>
                <a href="{{ route('admin.employees.index') }}" class="px-6 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
