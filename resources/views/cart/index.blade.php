@extends('layouts.app')

@section('title', __('messages.cart_title'))

@section('content')
<div class="container-x py-8">

    <h1 class="font-display text-3xl font-bold text-honey-800 mb-6">{{ __('messages.cart_title') }}</h1>

    @if(empty($cartItems))
        <div class="card p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 mx-auto text-cream-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <p class="text-gray-600 mb-4">{{ __('messages.cart_empty') }}</p>
            <a href="{{ route('shop.index') }}" class="btn-primary">{{ __('messages.cart_continue_shopping') }}</a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-6">

            <!-- Items -->
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('cart.update') }}">
                    @csrf
                    <div class="card overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-cream-100 text-sm text-gray-600">
                                <tr>
                                    <th class="text-left px-4 py-3">{{ __('messages.cart_product') }}</th>
                                    <th class="text-center px-4 py-3">{{ __('messages.cart_price') }}</th>
                                    <th class="text-center px-4 py-3">{{ __('messages.cart_qty') }}</th>
                                    <th class="text-right px-4 py-3">{{ __('messages.cart_subtotal') }}</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-cream-100">
                                @foreach($cartItems as $item)
                                    <tr>
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-14 h-14 rounded-lg overflow-hidden bg-cream-100 flex-shrink-0">
                                                    @if($item->product->image)
                                                        <img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-cover" alt="{{ $item->product->name() }}">
                                                    @endif
                                                </div>
                                                <div>
                                                    <a href="{{ route('shop.product', $item->product->slug) }}" class="font-medium hover:text-honey-600">{{ $item->product->name() }}</a>
                                                    <div class="text-xs text-gray-500">{{ $item->product->unit() }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 text-center">৳{{ number_format($item->unit_price, 0) }}</td>
                                        <td class="px-4 py-4 text-center">
                                            <input type="number" name="quantities[{{ $item->product->id }}]" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                                   class="input-field !w-20 !py-1.5 text-center mx-auto">
                                        </td>
                                        <td class="px-4 py-4 text-right font-semibold text-honey-700">৳{{ number_format($item->subtotal, 0) }}</td>
                                        <td class="px-4 py-4 text-center">
                                            <a href="{{ route('cart.remove', $item->product->id) }}" class="text-red-500 hover:text-red-700" title="{{ __('messages.cart_remove') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <button type="submit" class="btn-secondary">{{ __('messages.cart_update') }}</button>
                        <a href="{{ route('cart.clear') }}" class="btn-ghost text-red-600 hover:bg-red-50" onclick="return confirm('Are you sure?')">{{ __('messages.cart_clear') }}</a>
                        <a href="{{ route('shop.index') }}" class="btn-ghost">{{ __('messages.cart_continue_shopping') }}</a>
                    </div>
                </form>
            </div>

            <!-- Summary -->
            <div>
                <div class="card p-6 sticky top-24">
                    <h2 class="font-display text-xl font-bold mb-4">{{ __('messages.order_summary') }}</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('messages.cart_subtotal') }}</span>
                            <span class="font-semibold">৳{{ number_format($subtotal, 0) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('messages.shipping_cost') }}</span>
                            <span class="font-semibold">৳{{ number_format(60, 0) }}</span>
                        </div>
                        <div class="border-t border-cream-200 pt-3 flex justify-between text-lg">
                            <span class="font-bold">{{ __('messages.total') }}</span>
                            <span class="font-bold text-honey-700">৳{{ number_format($subtotal + 60, 0) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full mt-6 text-base !py-3">
                        {{ __('messages.cart_proceed_checkout') }}
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
