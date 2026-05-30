@extends('layouts.app')

@section('title', 'Recruitment')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Recruitment</h1>
    </div>

    <x-alert/>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Job Openings</h2>
            <a href="{{ route('admin.recruitment.create') }}" class="inline-flex items-center px-4 py-2 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">+ Create Job Opening</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Title</th>
                        <th class="text-left px-6 py-4 font-semibold">Department</th>
                        <th class="text-left px-6 py-4 font-semibold">Location</th>
                        <th class="text-left px-6 py-4 font-semibold">Vacancies</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                        <th class="text-left px-6 py-4 font-semibold">Posted Date</th>
                        <th class="text-left px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($jobOpenings as $job)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium">{{ $job->title }}</td>
                        <td class="px-6 py-4">{{ $job->department }}</td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $job->location }}</td>
                        <td class="px-6 py-4">{{ $job->vacancies }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $job->status == 'open' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $job->status == 'closed' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $job->status == 'on_hold' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $job->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.recruitment.edit', $job) }}" class="px-3 py-1.5 text-xs font-medium text-[#64748B] bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#64748B]">No job openings found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Applications</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#1E3A8A]/5 text-[#64748B] text-xs uppercase tracking-wider">
                        <th class="text-left px-6 py-4 font-semibold">Applicant Name</th>
                        <th class="text-left px-6 py-4 font-semibold">Email</th>
                        <th class="text-left px-6 py-4 font-semibold">Job Title</th>
                        <th class="text-left px-6 py-4 font-semibold">Status</th>
                        <th class="text-left px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($applications as $application)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium">{{ $application->applicant_name }}</td>
                        <td class="px-6 py-4 text-[#64748B]">{{ $application->email }}</td>
                        <td class="px-6 py-4">{{ $application->jobTitle }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $application->status == 'pending' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $application->status == 'reviewed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $application->status == 'shortlisted' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $application->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $application->status == 'hired' ? 'bg-green-100 text-green-800' : '' }}">
                                {{ ucfirst($application->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('admin.recruitment.application.update', $application->id) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" :class="{'border-red-500': errors.status}" class="px-2 py-1.5 border border-gray-300 rounded-lg text-xs text-[#64748B] focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                                    <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                    <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="hired" {{ $application->status == 'hired' ? 'selected' : '' }}>Hired</option>
                                </select>
                                <p x-show="success" x-text="success" class="text-green-600 text-xs mr-1"></p>
                                <p x-show="error" x-text="error" class="text-red-500 text-xs mr-1"></p>
                                <button type="submit" :disabled="loading" class="px-2.5 py-1.5 text-xs font-medium text-white bg-[#1E3A8A] rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
                                    <span x-show="!loading">Update</span>
                                    <span x-show="loading">Processing...</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-[#64748B]">No applications found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
