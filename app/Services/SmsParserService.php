<?php

namespace App\Services;

/**
 * SMS Parser Service
 * Parses bKash / Nagad / Rocket "received money" SMS texts
 * and extracts: provider, trx_id, amount, sender_phone
 */
class SmsParserService
{
    /**
     * Parse an incoming SMS text.
     *
     * @param string $text  Full SMS body
     * @param string|null $senderId  Sender ID from SMS header (e.g. 16216)
     * @return array|null  ['provider', 'trx_id', 'amount', 'sender_phone'] or null if not a payment SMS
     */
    public static function parse(string $text, ?string $senderId = null): ?array
    {
        $text   = trim($text);
        $lower  = strtolower($text);

        // Detect provider
        $provider = self::detectProvider($text, $senderId);
        if (!$provider) {
            return null;
        }

        // Only proceed if this is a "received money" type SMS
        if (!self::isReceivedMoneySms($lower)) {
            return null;
        }

        // Extract fields using provider-specific patterns
        $trxId     = self::extractTrxId($text, $provider);
        $amount    = self::extractAmount($text);
        $senderPh  = self::extractSenderPhone($text);

        if (!$trxId || !$amount) {
            return null;
        }

        return [
            'provider'      => $provider,             // bkash | nagad | rocket
            'trx_id'        => $trxId,
            'amount'        => $amount,               // float, e.g. 550.00
            'sender_phone'  => $senderPh,             // may be null if not detected
            'raw_text'      => $text,
        ];
    }

    /**
     * Detect which payment provider the SMS is from.
     */
    protected static function detectProvider(string $text, ?string $senderId): ?string
    {
        $lower = strtolower($text);

        // By sender ID (most reliable)
        if ($senderId) {
            $sid = preg_replace('/\D/', '', $senderId);
            return match(true) {
                in_array($sid, ['16216', '16217'])           => 'bkash',
                str_starts_with($sid, '165') || $sid === '16567' => 'nagad',
                str_starts_with($sid, '159')                  => 'rocket',
                default => null,
            };
        }

        // Fallback: by keywords in text
        if (str_contains($lower, 'bkash') || str_contains($lower, 'b-kash')) return 'bkash';
        if (str_contains($lower, 'nagad'))                                     return 'nagad';
        if (str_contains($lower, 'rocket') || str_contains($lower, 'dbbl'))   return 'rocket';

        return null;
    }

    /**
     * Check if this is a "money received" SMS (not sent/bill/other).
     */
    protected static function isReceivedMoneySms(string $lower): bool
    {
        return str_contains($lower, 'received')
            || str_contains($lower, 'has been credited')
            || str_contains($lower, 'cash in')
            || str_contains($lower, 'cash-in');
    }

    /**
     * Extract Transaction ID using provider-specific regex patterns.
     */
    protected static function extractTrxId(string $text, string $provider): ?string
    {
        $patterns = [
            // bKash style: TrxID: 8ABC123DEF  /  TrxID 8ABC123DEF  /  Transaction ID: 8ABC123DEF
            '/\b(?:trxid|trnid|txn id|transaction id)[:\s]*([a-z0-9]{6,15})\b/i',
            // Generic: any 8-12 char alphanumeric near "ID" keyword
            '/\bID[:\s]+([A-Z0-9]{8,15})\b/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                return strtoupper($m[1]);
            }
        }
        return null;
    }

    /**
     * Extract received amount.
     */
    protected static function extractAmount(string $text): ?float
    {
        // Pattern: "Tk 550.00" / "550.00 Tk" / "Amount: 550"
        $patterns = [
            '/\bTk\.?\s*(\d+(?:\.\d{1,2})?)/i',
            '/\bamount[:\s]*(\d+(?:\.\d{1,2})?)/i',
            '/\b(\d+(?:\.\d{1,2})?)\s*Tk/i',
            '/\breceived\s+(?:tk\.?\s*)?(\d+(?:\.\d{1,2})?)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                return (float) $m[1];
            }
        }
        return null;
    }

    /**
     * Extract sender phone (the customer who paid).
     */
    protected static function extractSenderPhone(string $text): ?string
    {
        // Bangladeshi mobile: 01XXXXXXXXX (11 digits starting 01)
        // Or +8801XXXXXXXXX
        if (preg_match('/\+?880?(01[0-9]{9})\b/', $text, $m)) {
            return $m[1];
        }
        if (preg_match('/\b(01[0-9]{9})\b/', $text, $m)) {
            return $m[1];
        }
        return null;
    }
}
