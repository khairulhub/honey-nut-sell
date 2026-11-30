<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.mail_payment_rejected_subject', ['order' => $order->order_number]) }}</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; color: #333;">

    <div style="background: linear-gradient(135deg, #FFB31F, #D97706); padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 20px;">
        <h1 style="color: white; margin: 0; font-size: 24px;">🍯 {{ config('app.name') }}</h1>
    </div>

    <h2 style="color: #dc2626;">❌ Payment Issue</h2>

    <p>Dear {{ $order->customer_name }},</p>

    <p>We couldn't verify your payment for order <strong>{{ $order->order_number }}</strong>. The transaction ID you submitted didn't match any payment we received.</p>

    <div style="background: #FEF2F2; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #dc2626;">
        <strong>Order Details:</strong><br>
        Order #: {{ $order->order_number }}<br>
        Amount: ৳{{ number_format($order->total, 0) }}<br>
        Payment Method: {{ strtoupper($order->payment_method) }}<br>
        Transaction ID submitted: {{ $order->transaction_id }}<br>
        Status: <strong style="color: #dc2626;">Cancelled</strong>
    </div>

    @if($order->admin_note)
    <div style="background: #FFFBEB; padding: 12px; border-radius: 8px; margin: 15px 0;">
        <strong>Note from store:</strong><br>
        {{ $order->admin_note }}
    </div>
    @endif

    <p><strong>What to do next:</strong></p>
    <ul>
        <li>Check your {{ strtoupper($order->payment_method) }} app for the correct Transaction ID</li>
        <li>Make sure you sent money to the correct number shown on checkout</li>
        <li>Place a new order with the correct TrxID</li>
        <li>If you believe this is an error, contact us immediately</li>
    </ul>

    <p style="margin-top: 20px;">
        <a href="{{ config('app.url') }}/contact" style="background: #F59E0B; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Contact Support</a>
    </p>

    <hr style="margin-top: 30px; border: 0; border-top: 1px solid #eee;">
    <p style="font-size: 12px; color: #888; margin-top: 10px;">
        {{ config('app.name') }}
    </p>
</body>
</html>
