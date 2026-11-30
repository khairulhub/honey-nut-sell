<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.invoice_title') }} - {{ $order->order_number }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DejaVu Sans', 'Noto Sans Bengali', sans-serif;
            color: #2c2c2c;
            font-size: 12px;
            line-height: 1.5;
        }
        .page {
            width: 100%;
            max-width: 210mm;
            margin: 0 auto;
            padding: 15mm 12mm;
        }

        /* ===== Top: Company Info ===== */
        .company-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 18px;
            border-bottom: 3px solid #F59E0B;
            margin-bottom: 18px;
        }
        .company {
            display: flex;
            gap: 14px;
        }
        .company-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #FFB31F, #D97706);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
        }
        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #B45309;
        }
        .company-info {
            color: #666;
            font-size: 11px;
            margin-top: 4px;
            line-height: 1.6;
        }

        .invoice-meta {
            text-align: right;
        }
        .invoice-title {
            font-size: 20px;
            font-weight: bold;
            color: #2c2c2c;
            letter-spacing: 0.5px;
        }
        .invoice-subtitle {
            font-size: 10px;
            color: #888;
            margin-top: 4px;
        }
        .meta-row {
            margin-top: 8px;
            font-size: 11px;
        }
        .meta-row strong { color: #444; }

        /* ===== Customer + Order info box ===== */
        .info-grid {
            display: flex;
            gap: 18px;
            background: #FFF9EB;
            border: 1px solid #FFE08F;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }
        .info-block { flex: 1; }
        .info-block h3 {
            font-size: 11px;
            text-transform: uppercase;
            color: #B45309;
            margin-bottom: 6px;
            letter-spacing: 0.6px;
        }
        .info-block p {
            font-size: 11px;
            color: #555;
            line-height: 1.7;
        }

        /* ===== Product Table ===== */
        .table-wrap {
            margin-bottom: 18px;
        }
        table.products {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        table.products th {
            background: #F59E0B;
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
        }
        table.products th.center { text-align: center; }
        table.products th.right { text-align: right; }
        table.products td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
        }
        table.products td.center { text-align: center; }
        table.products td.right { text-align: right; }
        table.products tr:nth-child(even) td { background: #FFFDF7; }

        /* ===== Subtotal area ===== */
        .totals {
            width: 50%;
            margin-left: auto;
            margin-bottom: 22px;
        }
        .totals .row {
            display: flex;
            justify-content: space-between;
            padding: 6px 12px;
            font-size: 12px;
        }
        .totals .row.total {
            background: #FFF9EB;
            border: 2px solid #F59E0B;
            border-radius: 6px;
            padding: 10px 12px;
            margin-top: 6px;
            font-size: 14px;
            font-weight: bold;
            color: #B45309;
        }

        /* ===== Policy ===== */
        .policy {
            background: #FAF6EE;
            border-left: 4px solid #F59E0B;
            padding: 14px 16px;
            border-radius: 4px;
            margin-bottom: 22px;
        }
        .policy h3 {
            font-size: 11px;
            text-transform: uppercase;
            color: #B45309;
            margin-bottom: 8px;
            letter-spacing: 0.6px;
        }
        .policy ul {
            list-style: none;
            font-size: 10.5px;
            color: #555;
            line-height: 1.8;
        }
        .policy ul li {
            position: relative;
            padding-left: 14px;
        }
        .policy ul li::before {
            content: "•";
            color: #F59E0B;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        /* ===== Signature ===== */
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-block {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px dashed #999;
            margin-top: 50px;
            padding-top: 6px;
            font-size: 11px;
            color: #555;
        }
        .signature-name {
            font-weight: bold;
            font-size: 12px;
            margin-top: 4px;
        }

        /* ===== Footer note ===== */
        .footer-note {
            margin-top: 24px;
            text-align: center;
            color: #999;
            font-size: 10px;
            padding-top: 14px;
            border-top: 1px solid #eee;
        }
        .thank-you {
            color: #B45309;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="page">

    <!-- ===== TOP: COMPANY INFO ===== -->
    <div class="company-header">
        <div class="company">
            <div class="company-logo">H</div>
            <div>
                <div class="company-name">
                    {{ app()->getLocale() === 'bn' ? $siteSettings->company_name_bn : $siteSettings->company_name }}
                </div>
                <div class="company-info">
                    {{ app()->getLocale() === 'bn' ? $siteSettings->company_address_bn : $siteSettings->company_address }}<br>
                    {{ __('messages.phone') }}: {{ $siteSettings->company_phone }}<br>
                    {{ __('messages.email') }}: {{ $siteSettings->company_email }}
                </div>
            </div>
        </div>
        <div class="invoice-meta">
            <div class="invoice-title">{{ __('messages.invoice_title') }}</div>
            <div class="invoice-subtitle">{{ __('messages.invoice_company') }} • {{ strtoupper($order->payment_method) }}</div>
            <div class="meta-row"><strong>{{ __('messages.order_number') }}:</strong> {{ $order->order_number }}</div>
            <div class="meta-row"><strong>{{ __('messages.order_date') }}:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</div>
        </div>
    </div>

    <!-- ===== CUSTOMER + PAYMENT INFO ===== -->
    <div class="info-grid">
        <div class="info-block">
            <h3>{{ __('messages.customer_info') }}</h3>
            <p>
                <strong>{{ $order->customer_name }}</strong><br>
                {{ $order->customer_phone }}<br>
                @if($order->customer_email) {{ $order->customer_email }}<br> @endif
                {{ $order->shipping_address }}<br>
                {{ $order->city }}, {{ $order->district }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}
            </p>
        </div>
        <div class="info-block">
            <h3>{{ __('messages.payment_info') }}</h3>
            <p>
                <strong>{{ __('messages.payment_method') }}:</strong> {{ strtoupper($order->payment_method) }}<br>
                <strong>{{ __('messages.payment_number') }}:</strong> {{ $order->payment_number ?: '—' }}<br>
                <strong>{{ __('messages.transaction_id') }}:</strong> {{ $order->transaction_id ?: '—' }}<br>
                <strong>{{ __('messages.payment_status') }}:</strong> {{ __('messages.pay_'.$order->payment_status) }}
            </p>
        </div>
    </div>

    <!-- ===== PRODUCT TABLE ===== -->
    <div class="table-wrap">
        <table class="products">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.invoice_product') }}</th>
                    <th class="center">{{ __('messages.invoice_qty') }}</th>
                    <th class="right">{{ __('messages.invoice_unit_price') }}</th>
                    <th class="right">{{ __('messages.invoice_total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $i => $item)
                    <tr>
                        <td class="center">{{ $i + 1 }}</td>
                        <td>{{ $item->name() }}</td>
                        <td class="center">{{ $item->quantity }}</td>
                        <td class="right">৳{{ number_format($item->price, 0) }}</td>
                        <td class="right">৳{{ number_format($item->subtotal, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ===== SUBTOTAL ===== -->
    <div class="totals">
        <div class="row">
            <span>{{ __('messages.invoice_subtotal') }}</span>
            <span>৳{{ number_format($order->subtotal, 0) }}</span>
        </div>
        <div class="row">
            <span>{{ __('messages.invoice_shipping') }}</span>
            <span>৳{{ number_format($order->shipping_cost, 0) }}</span>
        </div>
        @if($order->discount > 0)
        <div class="row">
            <span>{{ __('messages.discount_price') }}</span>
            <span>-৳{{ number_format($order->discount, 0) }}</span>
        </div>
        @endif
        <div class="row total">
            <span>{{ __('messages.invoice_grand_total') }}</span>
            <span>৳{{ number_format($order->total, 0) }}</span>
        </div>
    </div>

    <!-- ===== POLICY ===== -->
    <div class="policy">
        <h3>{{ __('messages.invoice_policy') }}</h3>
        <ul>
            @forelse($policy as $p)
                <li>{{ $p->instructions() ?: $p->value }}</li>
            @empty
                <li>Products are non-refundable once delivered unless damaged.</li>
                <li>Please keep this invoice for future reference and warranty claims.</li>
                <li>Delivery usually takes 2-4 business days inside Bangladesh.</li>
                <li>For any complaint, contact us within 24 hours of delivery.</li>
            @endforelse
        </ul>
    </div>

    <!-- ===== SIGNATURE ===== -->
    <div class="signature">
        <div class="signature-block">
            <div class="signature-line">
                <div class="signature-name">{{ $order->customer_name }}</div>
                {{ __('messages.customer_info') }}
            </div>
        </div>
        <div class="signature-block">
            <div class="signature-line">
                <div class="signature-name">{{ app()->getLocale() === 'bn' ? $siteSettings->company_name_bn : $siteSettings->company_name }}</div>
                {{ __('messages.invoice_signature') }}
            </div>
        </div>
    </div>

    <!-- ===== FOOTER NOTE ===== -->
    <div class="footer-note">
        <div class="thank-you">{{ __('messages.invoice_thank_you') }}</div>
        <div style="margin-top:6px;">
            {{ app()->getLocale() === 'bn' ? $siteSettings->company_name_bn : $siteSettings->company_name }}
            • {{ $siteSettings->company_phone }}
            • {{ $siteSettings->company_email }}
        </div>
    </div>

</div>
</body>
</html>
