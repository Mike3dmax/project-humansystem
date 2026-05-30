@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-900 rounded-xl flex items-center justify-center mx-auto mb-4">
                <span class="text-white font-bold text-2xl">H</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create Account</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Register for a new account</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition" :class="{ 'border-red-500': errors.name }">
                    <p x-show="errors.name" x-text="errors.name" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition" :class="{ 'border-red-500': errors.email }">
                    <p x-show="errors.email" x-text="errors.email" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                    <input type="password" name="password" id="password" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition" :class="{ 'border-red-500': errors.password }">
                    <p x-show="errors.password" x-text="errors.password" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition">
                    <p x-show="errors.password" x-text="errors.password" class="text-red-500 text-xs mt-1"></p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Type</label>
                    <p x-show="errors.role" x-text="errors.role" class="text-red-500 text-xs"></p>
                    <div class="flex gap-4 mt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="role" value="employee" checked class="text-blue-900 focus:ring-blue-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Employee</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="role" value="admin" class="text-blue-900 focus:ring-blue-500">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Admin</span>
                        </label>
                    </div>
                </div>

                <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>

                <button type="submit" :disabled="loading" class="w-full py-2.5 bg-blue-900 text-white rounded-lg font-medium hover:bg-blue-800 focus:ring-4 focus:ring-blue-500/30 transition disabled:opacity-50">
                    <span x-show="!loading">Create Account</span>
                    <span x-show="loading">Creating account...</span>
                </button>

                <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-4">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-blue-900 dark:text-blue-400 hover:underline font-medium">Sign in</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
