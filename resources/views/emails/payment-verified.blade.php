<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.mail_payment_verified_subject', ['order' => $order->order_number]) }}</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; color: #333;">

    <div style="background: linear-gradient(135deg, #FFB31F, #D97706); padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 20px;">
        <h1 style="color: white; margin: 0; font-size: 24px;">🍯 {{ config('app.name') }}</h1>
    </div>

    <h2 style="color: #B45309;">✓ Payment Verified!</h2>

    <p>Dear {{ $order->customer_name }},</p>

    <p>Great news! Your payment for order <strong>{{ $order->order_number }}</strong> has been <strong style="color: #16a34a;">verified successfully</strong>.</p>

    <div style="background: #FFF9EB; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <strong>Order Details:</strong><br>
        Order #: {{ $order->order_number }}<br>
        Total: ৳{{ number_format($order->total, 0) }}<br>
        Payment Method: {{ strtoupper($order->payment_method) }}<br>
        Transaction ID: {{ $order->transaction_id }}<br>
        Status: <strong style="color: #16a34a;">Confirmed</strong> — Now being processed
    </div>

    <p>Your order is now being prepared for shipping. You'll receive another email when it's shipped.</p>

    <p style="margin-top: 20px;">
        <a href="{{ config('app.url') }}/my-orders/{{ $order->order_number }}" style="background: #F59E0B; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Track My Order</a>
    </p>

    <hr style="margin-top: 30px; border: 0; border-top: 1px solid #eee;">
    <p style="font-size: 12px; color: #888; margin-top: 10px;">
        Thank you for shopping with us!<br>
        {{ config('app.name') }}
    </p>
</body>
</html>
