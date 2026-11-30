@extends('layouts.app')

@section('title', __('messages.order_placed_successfully'))

@section('content')
<div class="container-x py-12">
    <div class="max-w-2xl mx-auto">

        <div class="text-center mb-8">
            <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center text-green-600 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h1 class="font-display text-3xl font-bold text-honey-800">{{ __('messages.order_placed_successfully') }}</h1>
            <p class="text-gray-600 mt-2">{{ __('messages.order_success_msg') }}</p>
        </div>

        <div class="card p-6">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-gray-500">{{ __('messages.order_number') }}</div>
                    <div class="font-mono font-bold text-honey-700 text-lg">{{ $order->order_number }}</div>
                </div>
                <div>
                    <div class="text-gray-500">{{ __('messages.order_date') }}</div>
                    <div class="font-medium">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                </div>
                <div>
                    <div class="text-gray-500">{{ __('messages.payment_status') }}</div>
                    <span class="badge-warning mt-1">{{ __('messages.pay_pending') }}</span>
                </div>
                <div>
                    <div class="text-gray-500">{{ __('messages.total') }}</div>
                    <div class="font-bold text-honey-700 text-lg">৳{{ number_format($order->total, 0) }}</div>
                </div>
            </div>

            <div class="border-t border-cream-200 mt-4 pt-4">
                <div class="text-gray-500 text-sm mb-2">{{ __('messages.order_items') }}</div>
                <ul class="text-sm space-y-1">
                    @foreach($order->items as $item)
                        <li class="flex justify-between">
                            <span>{{ $item->name() }} × {{ $item->quantity }}</span>
                            <span class="font-medium">৳{{ number_format($item->subtotal, 0) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3 justify-center">
            <a href="{{ route('checkout.invoice', $order->order_number) }}" target="_blank" class="btn-primary">
                {{ __('messages.download_invoice') }}
            </a>
            <a href="{{ route('shop.index') }}" class="btn-secondary">{{ __('messages.cart_continue_shopping') }}</a>
        </div>
    </div>
</div>
@endsection
