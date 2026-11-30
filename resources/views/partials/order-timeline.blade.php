@php
    /**
     * Reusable Order Status Timeline partial
     * Pass $order variable to it
     *
     * Steps logic:
     * - order_placed   -> always completed (order was created)
     * - payment_pending -> in progress if payment_status = pending, completed if verified
     * - payment_verified-> completed when payment_status = verified
     * - processing     -> completed when status in (processing, shipped, delivered)
     * - shipped        -> completed when status in (shipped, delivered)
     * - delivered      -> completed when status = delivered
     * - cancelled      -> shown only if order is cancelled (special red state)
     */

    $isCancelled = $order->status === 'cancelled' || $order->payment_status === 'rejected';

    $steps = [
        [
            'label'      => __('messages.timeline_order_placed'),
            'icon'       => '📝',
            'completed'  => true, // always, since order exists
            'inProgress' => false,
            'date'       => $order->created_at?->format('d M, h:i A'),
        ],
        [
            'label'      => __('messages.timeline_payment_pending'),
            'icon'       => '⏳',
            'completed'  => in_array($order->payment_status, ['verified'])
                            || in_array($order->status, ['confirmed','processing','shipped','delivered']),
            'inProgress' => $order->payment_status === 'pending' && !$isCancelled,
            'date'       => $order->paid_at?->format('d M, h:i A'),
        ],
        [
            'label'      => __('messages.timeline_payment_verified'),
            'icon'       => '✅',
            'completed'  => $order->payment_status === 'verified'
                            || in_array($order->status, ['processing','shipped','delivered']),
            'inProgress' => false,
            'date'       => $order->verified_at?->format('d M, h:i A'),
        ],
        [
            'label'      => __('messages.timeline_processing'),
            'icon'       => '📦',
            'completed'  => in_array($order->status, ['shipped','delivered']),
            'inProgress' => $order->status === 'processing',
            'date'       => null,
        ],
        [
            'label'      => __('messages.timeline_shipped'),
            'icon'       => '🚚',
            'completed'  => $order->status === 'delivered',
            'inProgress' => $order->status === 'shipped',
            'date'       => null,
        ],
        [
            'label'      => __('messages.timeline_delivered'),
            'icon'       => '🎉',
            'completed'  => $order->status === 'delivered',
            'inProgress' => false,
            'date'       => null,
        ],
    ];
@endphp

<div class="space-y-0">
    @foreach($steps as $i => $step)
        @php
            $isLast = $i === count($steps) - 1;
            $stateClass = $step['completed']
                ? 'bg-green-500 text-white'
                : ($step['inProgress'] ? 'bg-honey-500 text-white animate-pulse' : 'bg-gray-100 text-gray-400');
            $lineClass = $step['completed'] ? 'bg-green-300' : 'bg-gray-100';
        @endphp

        <div class="flex items-start gap-3">
            <div class="flex flex-col items-center">
                <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm {{ $stateClass }} transition-all duration-300">
                    @if($step['completed'])
                        ✓
                    @elseif($step['inProgress'])
                        {{ $step['icon'] }}
                    @else
                        {{ $i + 1 }}
                    @endif
                </div>
                @if(!$isLast)
                    <div class="w-0.5 h-8 {{ $lineClass }} mt-1 transition-all duration-300"></div>
                @endif
            </div>

            <div class="flex-1 pb-2">
                <div class="text-sm font-medium {{ $step['completed'] ? 'text-gray-800' : ($step['inProgress'] ? 'text-honey-700' : 'text-gray-400') }}">
                    {{ $step['label'] }}
                    @if($step['inProgress'])
                        <span class="text-xs text-honey-600 ml-1">({{ __('messages.in_progress') }})</span>
                    @endif
                </div>
                @if($step['date'])
                    <div class="text-xs text-gray-400 mt-0.5">{{ $step['date'] }}</div>
                @endif
            </div>
        </div>
    @endforeach

    @if($isCancelled)
        <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-3">
            <div class="flex items-center gap-2 text-red-700 font-semibold text-sm">
                <span>❌</span>
                <span>{{ __('messages.timeline_order_cancelled') }}</span>
            </div>
            @if($order->admin_note)
                <div class="text-xs text-red-600 mt-1">{{ $order->admin_note }}</div>
            @endif
        </div>
    @endif
</div>
