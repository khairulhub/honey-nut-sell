<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.mail_status_updated_subject', ['order' => $order->order_number, 'status' => __('messages.status_'.$order->status)]) }}</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; color: #333;">

    <div style="background: linear-gradient(135deg, #FFB31F, #D97706); padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 20px;">
        <h1 style="color: white; margin: 0; font-size: 24px;">🍯 {{ config('app.name') }}</h1>
    </div>

    <h2 style="color: #B45309;">📦 Order Status Update</h2>

    <p>Dear {{ $order->customer_name }},</p>

    <p>Your order <strong>{{ $order->order_number }}</strong> status has been updated.</p>

    <div style="background: #FFF9EB; padding: 15px; border-radius: 8px; margin: 20px 0; text-align: center;">
        <div style="font-size: 12px; color: #888; margin-bottom: 5px;">NEW STATUS</div>
        <div style="font-size: 22px; font-weight: bold; color: #B45309;">
            @if($order->status === 'confirmed') ✅ Confirmed
            @elseif($order->status === 'processing') 📦 Processing
            @elseif($order->status === 'shipped') 🚚 Shipped
            @elseif($order->status === 'delivered') 🎉 Delivered
            @elseif($order->status === 'cancelled') ❌ Cancelled
            @else {{ ucfirst($order->status) }}
            @endif
        </div>
    </div>

    @if($order->status === 'shipped')
        <p>Great news! Your order is on the way. It will be delivered to:</p>
        <div style="background: #F9FAFB; padding: 10px; border-radius: 5px; margin: 10px 0; font-size: 14px;">
            {{ $order->shipping_address }}<br>
            {{ $order->city }}, {{ $order->district }}
        </div>
    @elseif($order->status === 'delivered')
        <p>Your order has been delivered. Thank you for shopping with us! We hope you love your honey.</p>
    @elseif($order->status === 'processing')
        <p>We're now preparing your order for shipping. You'll be notified once it ships.</p>
    @endif

    <p style="margin-top: 20px;">
        <a href="{{ config('app.url') }}/my-orders/{{ $order->order_number }}" style="background: #F59E0B; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">View Full Order Details</a>
    </p>

    <hr style="margin-top: 30px; border: 0; border-top: 1px solid #eee;">
    <p style="font-size: 12px; color: #888; margin-top: 10px;">
        {{ config('app.name') }}
    </p>
</body>
</html>
