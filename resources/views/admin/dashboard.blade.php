@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-3 md:p-4">
        <div class="text-[10px] text-gray-500 uppercase">Total Orders</div>
        <div class="text-xl md:text-2xl font-bold text-honey-700 mt-0.5">{{ $stats->total_orders }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 md:p-4">
        <div class="text-[10px] text-gray-500 uppercase">Pending</div>
        <div class="text-xl md:text-2xl font-bold text-yellow-600 mt-0.5">{{ $stats->pending_orders }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 md:p-4">
        <div class="text-[10px] text-gray-500 uppercase">Verified</div>
        <div class="text-xl md:text-2xl font-bold text-green-600 mt-0.5">{{ $stats->verified_orders }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 md:p-4">
        <div class="text-[10px] text-gray-500 uppercase">Revenue</div>
        <div class="text-xl md:text-2xl font-bold text-honey-700 mt-0.5">৳{{ number_format($stats->total_revenue, 0) }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 md:p-4">
        <div class="text-[10px] text-gray-500 uppercase">Products</div>
        <div class="text-xl md:text-2xl font-bold text-gray-700 mt-0.5">{{ $stats->total_products }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 md:p-4">
        <div class="text-[10px] text-gray-500 uppercase">Categories</div>
        <div class="text-xl md:text-2xl font-bold text-gray-700 mt-0.5">{{ $stats->total_categories }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-4 md:gap-6">

    <!-- Recent Orders Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold text-sm">📦 Recent Orders</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-honey-600 text-xs hover:underline">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th class="text-right">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="font-mono text-honey-700 text-xs">{{ $order->order_number }}</td>
                            <td>
                                <div class="font-medium text-xs">{{ $order->customer_name }}</div>
                                <div class="text-[10px] text-gray-400">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="text-right font-semibold text-xs">৳{{ number_format($order->total, 0) }}</td>
                            <td class="text-center"><span class="{{ $order->statusBadgeClass() }}">{{ __('messages.status_'.$order->status) }}</span></td>
                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-icon btn-icon-view" title="View">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-6 text-gray-400 text-xs">No orders yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pending Payments Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold text-sm">⏳ Pending Payments</h3>
            <a href="{{ route('admin.orders.index', ['payment_status' => 'pending']) }}" class="text-honey-600 text-xs hover:underline">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Method</th>
                        <th>TrxID</th>
                        <th class="text-right">Amount</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPayments as $order)
                        <tr>
                            <td class="font-mono text-honey-700 text-xs">{{ $order->order_number }}</td>
                            <td class="uppercase text-xs">{{ $order->payment_method }}</td>
                            <td class="font-mono text-[10px]">{{ $order->transaction_id ?: '—' }}</td>
                            <td class="text-right font-semibold text-xs">৳{{ number_format($order->total, 0) }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-icon btn-icon-view" title="Verify">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-6 text-gray-400 text-xs">No pending payments</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
