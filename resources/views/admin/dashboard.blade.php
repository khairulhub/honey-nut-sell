@extends('layouts.admin')

@section('page_title', __('messages.admin_dashboard'))

@section('content')

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs text-gray-500 uppercase">{{ __('messages.total_orders') }}</div>
        <div class="text-3xl font-bold text-honey-700 mt-1">{{ $stats->total_orders }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs text-gray-500 uppercase">{{ __('messages.pending_orders') }}</div>
        <div class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats->pending_orders }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs text-gray-500 uppercase">{{ __('messages.verified_orders') }}</div>
        <div class="text-3xl font-bold text-green-600 mt-1">{{ $stats->verified_orders }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs text-gray-500 uppercase">{{ __('messages.total_revenue') }}</div>
        <div class="text-3xl font-bold text-honey-700 mt-1">৳{{ number_format($stats->total_revenue, 0) }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs text-gray-500 uppercase">{{ __('messages.total_products') }}</div>
        <div class="text-3xl font-bold text-gray-700 mt-1">{{ $stats->total_products }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-xs text-gray-500 uppercase">{{ __('messages.total_categories') }}</div>
        <div class="text-3xl font-bold text-gray-700 mt-1">{{ $stats->total_categories }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold">{{ __('messages.recent_orders') }}</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-honey-600 text-sm hover:underline">{{ __('messages.view') }} →</a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                <tr>
                    <th class="text-left px-5 py-2">Order #</th>
                    <th class="text-left px-5 py-2">Customer</th>
                    <th class="text-right px-5 py-2">Total</th>
                    <th class="text-center px-5 py-2">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($recentOrders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-honey-700 hover:underline">{{ $order->order_number }}</a></td>
                        <td class="px-5 py-3">{{ $order->customer_name }}<div class="text-xs text-gray-400">{{ $order->customer_phone }}</div></td>
                        <td class="px-5 py-3 text-right font-semibold">৳{{ number_format($order->total, 0) }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="{{ $order->statusBadgeClass() }}">{{ __('messages.status_'.$order->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-gray-400">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pending Payments -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold">{{ __('messages.pending_payments') }}</h3>
            <a href="{{ route('admin.orders.index', ['payment_status' => 'pending']) }}" class="text-honey-600 text-sm hover:underline">{{ __('messages.view') }} →</a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                <tr>
                    <th class="text-left px-5 py-2">Order #</th>
                    <th class="text-left px-5 py-2">Method</th>
                    <th class="text-left px-5 py-2">TrxID</th>
                    <th class="text-right px-5 py-2">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pendingPayments as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-honey-700 hover:underline">{{ $order->order_number }}</a></td>
                        <td class="px-5 py-3 uppercase">{{ $order->payment_method }}</td>
                        <td class="px-5 py-3 font-mono text-xs">{{ $order->transaction_id }}</td>
                        <td class="px-5 py-3 text-right font-semibold">৳{{ number_format($order->total, 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-gray-400">No pending payments.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
