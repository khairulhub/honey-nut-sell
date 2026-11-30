@extends('layouts.app')

@section('title', __('messages.login_title'))

@section('content')
<div class="container-x py-12">
    <div class="max-w-md mx-auto">
        <div class="card p-8">
            <h1 class="font-display text-2xl font-bold text-honey-800 text-center mb-6">{{ __('messages.login_title') }}</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.phone_or_email') }}</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required autofocus class="input-field">
                        @error('phone') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.password') }}</label>
                        <input type="password" name="password" required class="input-field">
                        @error('password') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-honey-500">
                        <label for="remember" class="ml-2 text-sm text-gray-700">{{ __('messages.remember_me') }}</label>
                    </div>
                    <button type="submit" class="btn-primary w-full !py-3">{{ __('messages.login_btn') }}</button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                {{ __('messages.no_account') }}
                <a href="{{ route('register') }}" class="text-honey-600 hover:text-honey-700 font-semibold">{{ __('messages.register_btn') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
