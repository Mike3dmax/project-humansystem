@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-semibold text-[#1E3A8A]" style="font-family: 'Inter', sans-serif;">Settings</h1>

    <x-alert/>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form x-data="formHandler()" @submit.prevent="submit($event)" method="POST" action="{{ route('admin.settings.update') }}" class="space-y-8">
            @csrf

            <p x-show="success" x-text="success" class="text-green-600 text-sm mb-4"></p>
            <p x-show="error" x-text="error" class="text-red-500 text-sm mb-4"></p>

            @foreach ($groups as $group => $settings)
            <div>
                <h2 class="text-lg font-semibold text-[#1E3A8A] mb-4 pb-2 border-b border-gray-200" style="font-family: 'Inter', sans-serif;">{{ ucfirst($group) }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($settings as $key => $value)
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-[#1E3A8A]">{{ ucfirst(str_replace('_', ' ', $key)) }}</label>
                        @if (in_array($key, ['address', 'description']))
                        <textarea name="settings[{{ $key }}]" rows="3" :class="{'border-red-500': errors['settings.{{ $key }}']}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">{{ old("settings.$key", $value) }}</textarea>
                        @else
                        <input type="{{ str_contains($key, 'email') ? 'email' : (str_contains($key, 'phone') ? 'tel' : (str_contains($key, 'rate') || str_contains($key, 'tax') ? 'number' : 'text')) }}" name="settings[{{ $key }}]" value="{{ old("settings.$key", $value) }}" step="{{ str_contains($key, 'rate') || str_contains($key, 'tax') ? '0.01' : '' }}" :class="{'border-red-500': errors['settings.{{ $key }}']}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#1E3A8A] focus:border-[#1E3A8A] outline-none">
                        @endif
                        <p x-show="errors['settings.{{ $key }}']" x-text="errors['settings.{{ $key }}']" class="text-red-500 text-xs mt-1"></p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach

            <div class="pt-4 border-t border-gray-200">
                <button type="submit" :disabled="loading" class="px-6 py-2.5 bg-[#1E3A8A] text-white text-sm font-medium rounded-lg hover:bg-[#1E3A8A]/90 transition-colors">
                    <span x-show="!loading">Save Settings</span>
                    <span x-show="loading">Processing...</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
