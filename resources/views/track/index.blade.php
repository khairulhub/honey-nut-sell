@extends('layouts.app')

@section('title', __('messages.track_order'))

@section('content')
<div class="container-x py-12">
    <div class="max-w-md mx-auto">

        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-honey-100 flex items-center justify-center text-honey-600 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h1 class="font-display text-3xl font-bold text-honey-800">{{ __('messages.track_order') }}</h1>
            <p class="text-gray-600 mt-2 text-sm">{{ __('messages.track_order_subtitle') }}</p>
        </div>

        <div class="card p-6">
            <form method="POST" action="{{ route('track.track') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.order_number') }} *</label>
                        <input type="text" name="order_number" value="{{ old('order_number') }}" required
                               placeholder="ORD-XXXXXXXX" class="input-field font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.customer_phone') }} *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                               placeholder="01XXXXXXXXX" class="input-field">
                        <div class="text-xs text-gray-500 mt-1">{{ __('messages.track_phone_hint') }}</div>
                    </div>
                    <button type="submit" class="btn-primary w-full !py-3">{{ __('messages.track_order_btn') }}</button>
                </div>
            </form>
        </div>

        @auth
            <div class="mt-6 text-center text-sm text-gray-600">
                {{ __('messages.or') }}
                <a href="{{ route('account.orders') }}" class="text-honey-600 hover:text-honey-700 font-semibold">{{ __('messages.view_my_orders') }}</a>
            </div>
        @endauth
    </div>
</div>
@endsection
