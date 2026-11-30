@extends('layouts.app')

@section('title', __('messages.my_orders'))

@section('content')
<div class="container-x py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="font-display text-3xl font-bold text-honey-800">{{ __('messages.my_orders') }}</h1>
        <a href="{{ route('shop.index') }}" class="btn-secondary">{{ __('messages.cart_continue_shopping') }}</a>
    </div>

    @if($orders->isEmpty())
        <div class="card p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 mx-auto text-cream-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-gray-600 mb-4">{{ __('messages.no_orders_yet') }}</p>
            <a href="{{ route('shop.index') }}" class="btn-primary">{{ __('messages.start_shopping') }}</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="card p-5 hover:shadow-soft transition-shadow">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="font-mono font-bold text-honey-700 text-lg">{{ $order->order_number }}</span>
                                <span class="{{ $order->statusBadgeClass() }}">{{ __('messages.status_'.$order->status) }}</span>
                                @if($order->payment_status === 'pending')
                                    <span class="badge-warning">{{ __('messages.pay_pending') }}</span>
                                @elseif($order->payment_status === 'verified')
                                    <span class="badge-success">{{ __('messages.pay_verified') }}</span>
                                @elseif($order->payment_status === 'rejected')
                                    <span class="badge-danger">{{ __('messages.pay_rejected') }}</span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-600">
                                {{ $order->created_at->format('d M Y, h:i A') }} •
                                {{ $order->items->count() }} {{ __('messages.order_items') }} •
                                <span class="font-semibold text-honey-700">৳{{ number_format($order->total, 0) }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('account.order-show', $order->order_number) }}" class="btn-primary !py-2 !px-4 text-sm">
                                {{ __('messages.view_details') }} →
                            </a>
                            <a href="{{ route('checkout.invoice', $order->order_number) }}" target="_blank" class="btn-secondary !py-2 !px-4 text-sm">
                                PDF
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
