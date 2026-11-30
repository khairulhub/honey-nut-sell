@extends('layouts.admin')

@section('page_title', __('messages.orders'))

@section('content')

<div class="mb-4 flex flex-wrap gap-2 items-center">
    <a href="{{ route('admin.orders.index') }}" class="btn-ghost !py-2 {{ !request('status') && !request('payment_status') ? 'bg-honey-100 text-honey-700' : '' }}">{{ __('messages.all') }}</a>
    <a href="{{ route('admin.orders.index', ['payment_status' => 'pending']) }}"  class="btn-ghost !py-2 {{ request('payment_status') === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}">{{ __('messages.pay_pending') }}</a>
    <a href="{{ route('admin.orders.index', ['payment_status' => 'verified']) }}" class="btn-ghost !py-2 {{ request('payment_status') === 'verified' ? 'bg-green-100 text-green-700' : '' }}">{{ __('messages.pay_verified') }}</a>
    <a href="{{ route('admin.orders.index', ['payment_status' => 'rejected']) }}" class="btn-ghost !py-2 {{ request('payment_status') === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">{{ __('messages.pay_rejected') }}</a>

    <form method="GET" class="ml-auto flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Order # / Phone / TrxID" class="input-field !py-2 w-56">
        <button class="btn-secondary !py-2">Search</button>
    </form>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
            <tr>
                <th class="text-left px-5 py-3">Order #</th>
                <th class="text-left px-5 py-3">Customer</th>
                <th class="text-left px-5 py-3">Method</th>
                <th class="text-left px-5 py-3">TrxID</th>
                <th class="text-right px-5 py-3">Total</th>
                <th class="text-center px-5 py-3">Payment</th>
                <th class="text-center px-5 py-3">Status</th>
                <th class="text-center px-5 py-3">Date</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-honey-700"><a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a></td>
                    <td class="px-5 py-3">
                        {{ $order->customer_name }}
                        <div class="text-xs text-gray-400">{{ $order->customer_phone }}</div>
                    </td>
                    <td class="px-5 py-3 uppercase text-xs">{{ $order->payment_method }}</td>
                    <td class="px-5 py-3 font-mono text-xs">{{ $order->transaction_id ?: '—' }}</td>
                    <td class="px-5 py-3 text-right font-semibold">৳{{ number_format($order->total, 0) }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($order->payment_status === 'pending')
                            <span class="badge-warning">{{ __('messages.pay_pending') }}</span>
                        @elseif($order->payment_status === 'verified')
                            <span class="badge-success">{{ __('messages.pay_verified') }}</span>
                        @else
                            <span class="badge-danger">{{ __('messages.pay_rejected') }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="{{ $order->statusBadgeClass() }}">{{ __('messages.status_'.$order->status) }}</span>
                    </td>
                    <td class="px-5 py-3 text-center text-xs text-gray-500">{{ $order->created_at->format('d M, h:i A') }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-honey-600 hover:underline text-xs">{{ __('messages.view') }} →</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="px-5 py-10 text-center text-gray-400">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $orders->links() }}</div>

@endsection
