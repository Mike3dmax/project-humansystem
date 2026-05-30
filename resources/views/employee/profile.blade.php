@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">My Profile</h1>

    <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('employee.profile') }}" class="space-y-6">
        @csrf

        <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
        <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-[#1E3A8A] mb-4">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" :class="{'border-red-500': errors.name}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                    <p x-show="errors.name" x-text="errors.name" class="text-xs text-red-500 mt-1"></p>
                    @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" readonly class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 cursor-not-allowed">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" :class="{'border-red-500': errors.phone}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                    <p x-show="errors.phone" x-text="errors.phone" class="text-xs text-red-500 mt-1"></p>
                    @error('phone')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $user->address) }}" :class="{'border-red-500': errors.address}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                    <p x-show="errors.address" x-text="errors.address" class="text-xs text-red-500 mt-1"></p>
                    @error('address')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-[#1E3A8A] mb-4">Change Password</h3>
            <p class="text-sm text-[#64748B] mb-4">Leave blank to keep current password. Fill in current password to set a new one.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Password</label>
                    <input type="password" id="current_password" name="current_password" :class="{'border-red-500': errors.current_password}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                    <p x-show="errors.current_password" x-text="errors.current_password" class="text-xs text-red-500 mt-1"></p>
                    @error('current_password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New Password</label>
                    <input type="password" id="password" name="password" :class="{'border-red-500': errors.password}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                    <p x-show="errors.password" x-text="errors.password" class="text-xs text-red-500 mt-1"></p>
                    @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" :class="{'border-red-500': errors.password_confirmation}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none bg-white dark:bg-gray-700 dark:text-gray-200">
                    <p x-show="errors.password_confirmation" x-text="errors.password_confirmation" class="text-xs text-red-500 mt-1"></p>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" :disabled="loading" class="px-6 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
                <span x-show="!loading">Update Profile</span>
                <span x-show="loading">Processing...</span>
            </button>
        </div>
    </form>
</div>
@endsection
