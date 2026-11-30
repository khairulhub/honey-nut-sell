@extends('layouts.admin')

@section('page_title', __('messages.order_details') . ' - ' . $order->order_number)

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="text-honey-600 hover:underline text-sm">← {{ __('messages.back') }}</a>
</div>

<div class="grid lg:grid-cols-3 gap-6">

    <!-- LEFT: items + payment screenshot -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Order Items -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 font-semibold">{{ __('messages.order_items') }}</div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="text-left px-5 py-2">Product</th>
                        <th class="text-center px-5 py-2">Qty</th>
                        <th class="text-right px-5 py-2">Price</th>
                        <th class="text-right px-5 py-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if($item->product_image)
                                        <img src="{{ asset('storage/'.$item->product_image) }}" class="w-10 h-10 rounded object-cover" alt="">
                                    @endif
                                    <div>
                                        <div class="font-medium">{{ $item->product_name_en }}</div>
                                        <div class="text-xs text-gray-400 font-bangla">{{ $item->product_name_bn }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-5 py-3 text-right">৳{{ number_format($item->price, 0) }}</td>
                            <td class="px-5 py-3 text-right font-semibold">৳{{ number_format($item->subtotal, 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-5 py-3 text-right text-gray-600">{{ __('messages.invoice_subtotal') }}</td>
                        <td class="px-5 py-3 text-right font-semibold">৳{{ number_format($order->subtotal, 0) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="px-5 py-3 text-right text-gray-600">{{ __('messages.invoice_shipping') }}</td>
                        <td class="px-5 py-3 text-right font-semibold">৳{{ number_format($order->shipping_cost, 0) }}</td>
                    </tr>
                    <tr class="bg-honey-50">
                        <td colspan="3" class="px-5 py-3 text-right font-bold text-honey-700">{{ __('messages.invoice_grand_total') }}</td>
                        <td class="px-5 py-3 text-right font-bold text-honey-700 text-lg">৳{{ number_format($order->total, 0) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Payment screenshot -->
        @if($order->payment_screenshot)
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 font-semibold">Payment Screenshot</div>
                <div class="p-5">
                    <img src="{{ asset('storage/'.$order->payment_screenshot) }}" alt="Payment proof" class="max-h-96 rounded-lg border border-gray-200">
                </div>
            </div>
        @endif

        <!-- Admin note -->
        @if($order->admin_note)
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
                <div class="text-xs uppercase font-semibold text-yellow-700 mb-1">Admin Note</div>
                <div class="text-sm">{{ $order->admin_note }}</div>
            </div>
        @endif
    </div>

    <!-- RIGHT: customer info, payment info, actions -->
    <div class="space-y-4">

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold mb-3 text-sm uppercase text-gray-500">{{ __('messages.customer_info') }}</h3>
            <div class="space-y-2 text-sm">
                <div><strong>{{ $order->customer_name }}</strong></div>
                <div class="text-gray-600">{{ $order->customer_phone }}</div>
                @if($order->customer_email)<div class="text-gray-600">{{ $order->customer_email }}</div>@endif
                <div class="text-gray-600">{{ $order->shipping_address }}</div>
                <div class="text-gray-600">{{ $order->city }}, {{ $order->district }} {{ $order->postal_code }}</div>
                @if($order->notes)
                    <div class="pt-2 border-t border-gray-100 mt-2">
                        <div class="text-xs text-gray-400">{{ __('messages.notes') }}</div>
                        <div>{{ $order->notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold mb-3 text-sm uppercase text-gray-500">{{ __('messages.payment_info') }}</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('messages.payment_method') }}</span>
                    <span class="font-semibold uppercase">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('messages.payment_number') }}</span>
                    <span class="font-mono">{{ $order->payment_number ?: '—' }}</span>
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

        <!-- Actions: Verify / Reject -->
        @if($order->payment_status === 'pending')
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="font-semibold mb-3 text-sm uppercase text-gray-500">{{ __('messages.verify_payment') }} / {{ __('messages.reject_payment') }}</h3>

                <form method="POST" action="{{ route('admin.orders.verify', $order) }}" class="mb-3">
                    @csrf
                    <textarea name="admin_note" rows="2" placeholder="Note (optional for verify)" class="input-field mb-2"></textarea>
                    <button class="btn-primary w-full !py-2.5" onclick="return confirm('Verify payment?')">✓ {{ __('messages.verify_payment') }}</button>
                </form>

                <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                    @csrf
                    <textarea name="admin_note" rows="2" required placeholder="Reason for rejection (required)" class="input-field mb-2"></textarea>
                    <button class="btn-danger w-full !py-2.5" onclick="return confirm('Reject payment and restore stock?')">✗ {{ __('messages.reject_payment') }}</button>
                </form>
            </div>
        @endif

        <!-- Update status -->
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold mb-3 text-sm uppercase text-gray-500">{{ __('messages.update_status') }}</h3>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                <select name="status" class="input-field mb-2">
                    @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" @selected($order->status === $s)>{{ __('messages.status_'.$s) }}</option>
                    @endforeach
                </select>
                <button class="btn-secondary w-full !py-2">{{ __('messages.update_status') }}</button>
            </form>
        </div>

        <a href="{{ route('checkout.invoice', $order->order_number) }}" target="_blank" class="btn-ghost w-full !py-2.5 text-center">PDF Invoice →</a>

    </div>
</div>

@endsection
