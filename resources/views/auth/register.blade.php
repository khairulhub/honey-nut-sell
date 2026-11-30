@extends('layouts.app')

@section('title', __('messages.register_title'))

@section('content')
<div class="container-x py-12">
    <div class="max-w-md mx-auto">
        <div class="card p-8">
            <h1 class="font-display text-2xl font-bold text-honey-800 text-center mb-6">{{ __('messages.register_title') }}</h1>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.customer_name') }}</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input-field">
                        @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.customer_phone') }}</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required class="input-field" placeholder="01XXXXXXXXX">
                        @error('phone') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.customer_email') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="input-field">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.city') }}</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.district') }}</label>
                            <input type="text" name="district" value="{{ old('district') }}" class="input-field">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.shipping_address') }}</label>
                        <textarea name="address" rows="2" class="input-field">{{ old('address') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.password') }}</label>
                        <input type="password" name="password" required class="input-field">
                        @error('password') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.confirm_password') }}</label>
                        <input type="password" name="password_confirmation" required class="input-field">
                    </div>
                    <button type="submit" class="btn-primary w-full !py-3">{{ __('messages.register_btn') }}</button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                {{ __('messages.have_account') }}
                <a href="{{ route('login') }}" class="text-honey-600 hover:text-honey-700 font-semibold">{{ __('messages.login_btn') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
