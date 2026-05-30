@extends('layouts.app')

@section('title', 'Edit Job Opening')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Edit Job Opening</h1>
        <a href="{{ route('admin.recruitment.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Back</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('admin.recruitment.update', $jobOpening) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
            <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Job Title</label>
                    <input type="text" name="title" value="{{ old('title', $jobOpening->title) }}" :class="{'border-red-500': errors.title}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                    <p x-show="errors.title" x-text="errors.title" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Department</label>
                    <select name="department" :class="{'border-red-500': errors.department}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                        <option value="">Select Department</option>
                        <option value="Engineering" {{ old('department', $jobOpening->department) == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                        <option value="Marketing" {{ old('department', $jobOpening->department) == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="Sales" {{ old('department', $jobOpening->department) == 'Sales' ? 'selected' : '' }}>Sales</option>
                        <option value="HR" {{ old('department', $jobOpening->department) == 'HR' ? 'selected' : '' }}>HR</option>
                        <option value="Finance" {{ old('department', $jobOpening->department) == 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Operations" {{ old('department', $jobOpening->department) == 'Operations' ? 'selected' : '' }}>Operations</option>
                    </select>
                    <p x-show="errors.department" x-text="errors.department" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Location</label>
                    <input type="text" name="location" value="{{ old('location', $jobOpening->location) }}" :class="{'border-red-500': errors.location}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                    <p x-show="errors.location" x-text="errors.location" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Number of Vacancies</label>
                    <input type="number" name="vacancies" value="{{ old('vacancies', $jobOpening->vacancies) }}" min="1" :class="{'border-red-500': errors.vacancies}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                    <p x-show="errors.vacancies" x-text="errors.vacancies" class="text-red-500 text-xs mt-1"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Description</label>
                    <textarea name="description" rows="5" :class="{'border-red-500': errors.description}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">{{ old('description', $jobOpening->description) }}</textarea>
                    <p x-show="errors.description" x-text="errors.description" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Requirements</label>
                    <textarea name="requirements" rows="5" :class="{'border-red-500': errors.requirements}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">{{ old('requirements', $jobOpening->requirements) }}</textarea>
                    <p x-show="errors.requirements" x-text="errors.requirements" class="text-red-500 text-xs mt-1"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Status</label>
                    <select name="status" :class="{'border-red-500': errors.status}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                        <option value="open" {{ old('status', $jobOpening->status) == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="closed" {{ old('status', $jobOpening->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="on_hold" {{ old('status', $jobOpening->status) == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                    </select>
                    <p x-show="errors.status" x-text="errors.status" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-[#1E3A8A]">Closes At</label>
                    <input type="date" name="closes_at" value="{{ old('closes_at', $jobOpening->closes_at?->format('Y-m-d')) }}" :class="{'border-red-500': errors.closes_at}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                    <p x-show="errors.closes_at" x-text="errors.closes_at" class="text-red-500 text-xs mt-1"></p>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                <button type="submit" :disabled="loading" class="px-6 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
                    <span x-show="!loading">Update Job Opening</span>
                    <span x-show="loading">Processing...</span>
                </button>
                <a href="{{ route('admin.recruitment.index') }}" class="px-6 py-2.5 border border-gray-300 text-[#64748B] text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
