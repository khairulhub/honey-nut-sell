@extends('layouts.app')

@section('title', __('messages.order_details') . ' - ' . $order->order_number)

@section('content')
<div class="container-x py-8">

    <div class="mb-4">
        <a href="{{ route('track.index') }}" class="text-honey-600 hover:underline text-sm">← {{ __('messages.track_another_order') }}</a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- LEFT: order items -->
        <div class="lg:col-span-2 space-y-6">

            <div class="card p-6">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-4">
                    <div>
                        <div class="text-sm text-gray-500">{{ __('messages.order_number') }}</div>
                        <div class="font-mono font-bold text-honey-700 text-xl">{{ $order->order_number }}</div>
                    </div>
                    <div class="text-left md:text-right">
                        <div class="text-sm text-gray-500">{{ __('messages.order_date') }}</div>
                        <div class="font-medium">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

                <div class="border-t border-cream-200 pt-4">
                    <div class="text-sm text-gray-500 mb-2">{{ __('messages.order_items') }}</div>
                    <ul class="divide-y divide-cream-100">
                        @foreach($order->items as $item)
                            <li class="py-2 flex justify-between text-sm">
                                <div>
                                    <div class="font-medium">{{ $item->name() }}</div>
                                    <div class="text-xs text-gray-400">{{ $item->quantity }} × ৳{{ number_format($item->price, 0) }}</div>
                                </div>
                                <div class="font-semibold">৳{{ number_format($item->subtotal, 0) }}</div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="border-t border-cream-200 mt-3 pt-3 flex justify-between text-lg font-bold text-honey-700">
                        <span>{{ __('messages.invoice_grand_total') }}</span>
                        <span>৳{{ number_format($order->total, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: timeline -->
        <div class="space-y-4">
            <div class="card p-5">
                <h3 class="font-semibold mb-4">{{ __('messages.order_status_timeline') }}</h3>
                @include('partials.order-timeline', ['order' => $order])
            </div>

            <div class="card p-5">
                <h3 class="font-semibold mb-3 text-sm uppercase text-gray-500">{{ __('messages.payment_info') }}</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('messages.payment_method') }}</span>
                        <span class="font-semibold uppercase">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('messages.transaction_id') }}</span>
                        <span class="font-mono font-semibold text-honey-700">{{ $order->transaction_id ?: '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('messages.payment_status') }}</span>
                        @if($order->payment_status === 'pending')
                            <span class="badge-warning">{{ __('messages.pay_pending') }}</span>
                        @elseif($order->payment_status === 'verified')
                            <span class="badge-success">{{ __('messages.pay_verified') }}</span>
                        @else
                            <span class="badge-danger">{{ __('messages.pay_rejected') }}</span>
                        @endif
                    </div>
                </div>
            </div>

            @if($order->payment_status === 'pending')
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-sm">
                    <div class="font-semibold text-yellow-800 mb-1">{{ __('messages.payment_being_verified') }}</div>
                    <div class="text-yellow-700">{{ __('messages.payment_being_verified_msg') }}</div>
                </div>
            @elseif($order->payment_status === 'verified')
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-sm">
                    <div class="font-semibold text-green-800 mb-1">✓ {{ __('messages.payment_verified_success') }}</div>
                    <div class="text-green-700">{{ __('messages.payment_verified_msg') }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
