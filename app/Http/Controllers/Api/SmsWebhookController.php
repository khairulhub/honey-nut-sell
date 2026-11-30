<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PaymentVerifiedMail;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Services\SmsParserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SmsWebhookController extends Controller
{
    /**
     * POST /api/sms-webhook
     *
     * Receives an SMS forwarded from the admin's phone (via SMS Forwarder apps
     * like "SMS Forwarder" by Shahid Awan, MacroDroid, Tasker, etc.)
     *
     * Expected payload (any of these fields):
     *   - text        (required) SMS body text
     *   - sender      (optional) Sender ID, e.g. 16216
     *   - timestamp   (optional)
     *
     * Authentication: Bearer token in Authorization header
     *   OR ?token=xxx in query string
     *   The token must match env('SMS_WEBHOOK_TOKEN') or a stored PaymentSetting.
     */
    public function receive(Request $request): JsonResponse
    {
        // ---- 1. Authenticate ----
        $token = $request->bearerToken() ?: $request->query('token');
        $expected = env('SMS_WEBHOOK_TOKEN')
            ?: PaymentSetting::get('sms_webhook_token');

        if (!$expected || !hash_equals($expected, (string) $token)) {
            Log::warning('SMS webhook: invalid token', ['ip' => $request->ip()]);
            return response()->json(['ok' => false, 'error' => 'unauthorized'], 401);
        }

        // ---- 2. Validate input ----
        $data = $request->validate([
            'text'      => 'required|string|max:2000',
            'sender'    => 'nullable|string|max:30',
            'timestamp' => 'nullable|string|max:30',
        ]);

        $text   = $data['text'];
        $sender = $data['sender'] ?? null;

        Log::info('SMS webhook received', ['sender' => $sender, 'text_preview' => substr($text, 0, 80)]);

        // ---- 3. Parse SMS ----
        $parsed = SmsParserService::parse($text, $sender);

        if (!$parsed) {
            Log::info('SMS webhook: not a payment SMS, ignoring', ['text' => $text]);
            return response()->json([
                'ok'      => true,
                'matched' => false,
                'reason'  => 'not_a_payment_sms',
            ]);
        }

        Log::info('SMS webhook: parsed payment', $parsed);

        // ---- 4. Find matching pending order ----
        $order = $this->findMatchingOrder($parsed);

        if (!$order) {
            Log::info('SMS webhook: no matching pending order found', $parsed);
            return response()->json([
                'ok'        => true,
                'matched'   => false,
                'reason'    => 'no_matching_pending_order',
                'parsed'    => $parsed,
            ]);
        }

        // ---- 5. Auto-verify! ----
        $order->update([
            'payment_status'    => 'verified',
            'status'            => 'confirmed',
            'verified_at'       => now(),
            'admin_note'        => 'Auto-verified from SMS webhook. TrxID matched: ' . $parsed['trx_id'],
            'transaction_id'    => $order->transaction_id ?: $parsed['trx_id'],
        ]);

        Log::info('SMS webhook: order auto-verified', ['order' => $order->order_number]);

        // ---- 6. Email customer ----
        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->send(new PaymentVerifiedMail($order));
            } catch (\Throwable $e) {
                Log::error('Auto-verify: failed to email customer: ' . $e->getMessage());
            }
        }

        return response()->json([
            'ok'            => true,
            'matched'       => true,
            'order_number'  => $order->order_number,
            'amount'        => $parsed['amount'],
            'provider'      => $parsed['provider'],
            'verified_at'   => now()->toIso8601String(),
        ]);
    }

    /**
     * Find a pending order that matches the parsed SMS data.
     * Matches by: payment_method = provider, total = amount, customer_phone = sender_phone (if known)
     */
    protected function findMatchingOrder(array $parsed): ?Order
    {
        $query = Order::where('payment_status', 'pending')
            ->where('payment_method', $parsed['provider'])
            ->where('total', $parsed['amount']);

        // If we know the sender phone, restrict by it (most reliable match)
        if (!empty($parsed['sender_phone'])) {
            $query->where('customer_phone', 'like', '%' . substr($parsed['sender_phone'], -10));
        }

        // If a TrxID was submitted by the customer, also try to match it
        if (!empty($parsed['trx_id'])) {
            $query->where(function ($q) use ($parsed) {
                $q->whereNull('transaction_id')
                  ->orWhere('transaction_id', $parsed['trx_id'])
                  ->orWhere('transaction_id', '');
            });
        }

        return $query->latest()->first();
    }
}
