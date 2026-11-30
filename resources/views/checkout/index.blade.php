@extends('layouts.app')

@section('title', __('messages.checkout_title'))

@section('content')
<div class="container-x py-8">

    <h1 class="font-display text-3xl font-bold text-honey-800 mb-6">{{ __('messages.checkout_title') }}</h1>

    <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid lg:grid-cols-3 gap-6">

            <!-- LEFT: Shipping + Payment -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Shipping -->
                <div class="card p-6">
                    <h2 class="font-display text-xl font-bold mb-4">{{ __('messages.checkout_shipping_info') }}</h2>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.customer_name') }} *</label>
                            <input type="text" name="customer_name" value="{{ auth()->user()->name ?? old('customer_name') }}" required class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.customer_phone') }} *</label>
                            <input type="text" name="customer_phone" value="{{ auth()->user()->phone ?? old('customer_phone') }}" required class="input-field">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.customer_email') }}</label>
                            <input type="email" name="customer_email" value="{{ auth()->user()->email ?? old('customer_email') }}" class="input-field">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.shipping_address') }} *</label>
                            <textarea name="shipping_address" required rows="2" class="input-field">{{ auth()->user()->address ?? old('shipping_address') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.city') }} *</label>
                            <input type="text" name="city" value="{{ auth()->user()->city ?? old('city') }}" required class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.district') }} *</label>
                            <input type="text" name="district" value="{{ auth()->user()->district ?? old('district') }}" required class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.postal_code') }}</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="input-field">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.notes') }}</label>
                            <textarea name="notes" rows="2" class="input-field">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="card p-6">
                    <h2 class="font-display text-xl font-bold mb-4">{{ __('messages.payment_information') }}</h2>

                    @php
                        $bkashMethod   = $paymentMethods->firstWhere('key', 'bkash');
                        $nagadMethod   = $paymentMethods->firstWhere('key', 'nagad');
                        $rocketMethod  = $paymentMethods->firstWhere('key', 'rocket');

                        $methods = collect([
                            ['key'=>'bkash',  'method'=>$bkashMethod,  'color'=>'bg-pink-500'],
                            ['key'=>'nagad',  'method'=>$nagadMethod,  'color'=>'bg-orange-500'],
                            ['key'=>'rocket', 'method'=>$rocketMethod, 'color'=>'bg-purple-700'],
                        ])->filter(fn($m) => $m['method'] && $m['method']->is_active);
                    @endphp

                    <div class="space-y-3">
                        @foreach($methods as $m)
                            <label class="block border border-cream-200 rounded-xl p-4 cursor-pointer hover:bg-cream-50 has-[:checked]:border-honey-500 has-[:checked]:bg-honey-50 transition">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="payment_method" value="{{ $m['key'] }}"
                                           class="mt-1 w-4 h-4 text-honey-500" @checked(old('payment_method') === $m['key'] || $loop->first) required>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block px-2 py-0.5 text-white text-xs font-bold rounded {{ $m['color'] }}">{{ strtoupper($m['key']) }}</span>
                                            <span class="font-semibold">{{ $m['method']->label() }}</span>
                                        </div>
                                        <div class="mt-2 text-sm">
                                            <span class="text-gray-500">{{ __('messages.payment_number') }}:</span>
                                            <span class="font-mono font-bold text-honey-700">{{ $m['method']->value }}</span>
                                        </div>
                                        @if($methodAccountType = $paymentMethods->firstWhere('key', $m['key'].'_account_type'))
                                            <div class="text-xs text-gray-500 mt-1">{{ __('messages.payment_account_type') }}: {{ $methodAccountType->value }}</div>
                                        @endif
                                        @if($m['method']->instructions())
                                            <div class="mt-3 bg-white border border-cream-200 rounded-lg p-3 text-sm text-gray-700 whitespace-pre-line">
                                                {{ $m['method']->instructions() }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-5 grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.transaction_id') }} *</label>
                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" required
                                   placeholder="e.g. 8ABC123DEF"
                                   class="input-field font-mono">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.payment_screenshot') }}</label>
                            <input type="file" name="payment_screenshot" accept="image/*"
                                   class="input-field !py-2 !px-0 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-honey-500 file:text-white">
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Summary -->
            <div>
                <div class="card p-6 sticky top-24">
                    <h2 class="font-display text-xl font-bold mb-4">{{ __('messages.order_summary') }}</h2>

                    <div class="space-y-2 max-h-64 overflow-y-auto mb-4">
                        @foreach($cartItems as $item)
                            <div class="flex gap-3 text-sm">
                                <div class="w-10 h-10 rounded bg-cream-100 overflow-hidden flex-shrink-0">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-cover" alt="">
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium truncate">{{ $item->product->name() }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->quantity }} × ৳{{ number_format($item->unit_price, 0) }}</div>
                                </div>
                                <div class="font-semibold">৳{{ number_format($item->subtotal, 0) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-2 text-sm border-t border-cream-200 pt-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('messages.cart_subtotal') }}</span>
                            <span class="font-semibold">৳{{ number_format($subtotal, 0) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('messages.shipping_cost') }}</span>
                            <span class="font-semibold">৳{{ number_format($shippingCost, 0) }}</span>
                        </div>
                        <div class="border-t border-cream-200 pt-2 flex justify-between text-lg">
                            <span class="font-bold">{{ __('messages.total') }}</span>
                            <span class="font-bold text-honey-700">৳{{ number_format($total, 0) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full mt-6 text-base !py-3">
                        {{ __('messages.place_order') }}
                    </button>

                    @if ($errors->any())
                        <div class="mt-3 text-sm text-red-600">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </form>
</div>
@endsection
