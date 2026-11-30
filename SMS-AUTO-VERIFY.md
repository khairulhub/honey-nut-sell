# 📲 SMS Auto-Verify (Zero Cost — No bKash/Nagad API)

This feature lets your Laravel server **auto-verify customer payments** by reading the SMS that arrives on **the admin's own phone** when a customer pays via bKash/Nagad/Rocket.

## 💡 How it works

```
1. Customer places order on website
   → submits TrxID + screenshot (current flow)

2. Customer opens bKash app and sends money to admin's bKash number

3. Admin's phone receives SMS from bKash:
   "You have received Tk 550.00 from 017XXXXXXXX. TrxID: 8ABC123DEF..."

4. A small SMS-forwarder app on admin's phone sends that SMS text
   to Laravel server: POST https://yoursite.com/api/sms-webhook

5. Laravel parses SMS → extracts TrxID + amount + sender phone
   → matches against pending orders
   → if match found → AUTO-VERIFIES payment!

6. Customer gets email + sees status update on "My Orders" page
   — no admin work needed!
```

## ✅ Why this is brilliant

- **Zero cost** — no bKash merchant API, no SSLCommerz, no payment gateway fees
- **100% legal** — admin reading their own SMS, not customer's
- **No Google Play restrictions** — admin uses any SMS-forwarder app
- **Works for all 3 providers** — bKash, Nagad, Rocket (admin's phone receives all)
- **Customer privacy preserved** — no app for customer to install
- **Real-time** — typically auto-verified within 5-10 seconds of payment
- **Fallback safety** — admin can still manually verify if auto fails

## 🚀 Setup (5 minutes total)

### Step 1 — Generate webhook token

On your PC (where Laravel is running), open terminal in project folder and run:

```bash
php artisan sms:generate-token
```

This will:
- Generate a random secure token
- Add it to your `.env` file as `SMS_WEBHOOK_TOKEN=xxxxx`
- Display the token + your webhook URL

**Save this token** — you'll paste it into the SMS-forwarder app.

### Step 2 — Find your webhook URL

Your webhook URL is:
```
http://YOUR-SERVER-IP:8000/api/sms-webhook
```

If running on localhost: `http://10.0.0.5:8000/api/sms-webhook` (use your PC's local IP)
If deployed online: `https://yoursite.com/api/sms-webhook`

> **Note**: For the admin's phone to reach your server, both devices must be on the same network (LAN) OR your Laravel server must be publicly accessible (use ngrok.com for testing).

### Step 3 — Install SMS Forwarder app on admin's phone

Pick **any one** of these free apps (all work great):

| App | Play Store Link | Why pick it |
|---|---|---|
| **SMS Forwarder** (by adrian.nahari) | [Play Store](https://play.google.com/store/search?q=sms%20forwarder) | Easiest UI, supports webhook HTTP POST |
| **MacroDroid** | [Play Store](https://play.google.com/store/apps/details?id=com.arlosoft.macrodroid) | Powerful automation, free version enough |
| **Tasker** | [Play Store](https://play.google.com/store/apps/details?id=net.dinglisch.android.taskerm) | Most powerful, ~$3 paid |
| **AutoForward SMS** | [Play Store](https://play.google.com/store/search?q=autoforward%20sms) | Simple, reliable |

**Recommended**: "SMS Forwarder" by adrian.nahari — free, simple, supports webhook out of the box.

### Step 4 — Configure the SMS Forwarder app

In the app, create a new rule:

**Trigger / Filter:**
- Sender = `16216` (bKash SMS sender ID)
- Or sender contains `bkash` (alternative)

**Action:**
- Type: HTTP POST / Webhook
- URL: `http://YOUR-SERVER-IP:8000/api/sms-webhook`
- Headers:
  ```
  Content-Type: application/json
  Authorization: Bearer YOUR_TOKEN_HERE
  ```
- Body (JSON):
  ```json
  {
    "text": "{{sms_body}}",
    "sender": "{{sms_sender}}",
    "timestamp": "{{sms_timestamp}}"
  }
  ```

Save the rule. Test by sending a small test SMS to admin's phone.

### Step 5 — Repeat for Nagad and Rocket

Create 2 more rules for:
- **Nagad**: sender ID is usually `16567` or starts with `165`
- **Rocket**: sender ID is usually `159XX`

You can also create a single rule that matches ALL incoming SMS — the Laravel server will ignore non-payment SMS automatically.

### Step 6 — Test end-to-end

1. Place a test order on your website (use the demo customer account)
2. Submit any TrxID (even fake — doesn't matter, server doesn't check input TrxID)
3. Send money to your admin's bKash (any small amount like 10 TK)
4. Within 5-10 seconds, check:
   - Your Laravel log: `storage/logs/laravel.log` — should show "order auto-verified"
   - The order's payment status should change to "Verified" automatically
   - Customer should receive email (if email configured)

🎉 Done! You now have auto-payment verification for 0 taka.

## 🔒 Security

- **Token authentication**: Every webhook call must include your `SMS_WEBHOOK_TOKEN`
- **HTTPS recommended** when deploying publicly
- **Token rotation**: Run `php artisan sms:generate-token --rotate` to generate a new token
- **Logging**: Every webhook call is logged with IP + parsed data
- **Idempotent**: If same SMS arrives twice, the second call finds no pending order and does nothing

## 📋 Supported SMS formats

The parser handles these formats (auto-detected):

### bKash (sender 16216)
```
You have received Tk 550.00 from 017XXXXXXXX (Customer Name).
TrxID: 8ABC123DEF.
Fee Tk 0.00. Balance Tk 12,345.67.
```

### Nagad (sender 16567)
```
You have received Tk 550.00 from 017XXXXXXXX.
Transaction ID: TXNABCD123456.
Charges: Tk 0.00. Balance: Tk 12,345.67.
```

### Rocket (sender 159XX)
```
Tk 550.00 received from 017XXXXXXXX.
TxnID: 19XXXXXX.
Available Balance: Tk 12,345.67.
```

### What gets ignored
- Sent money SMS (only "received" type triggers verify)
- Bill pay SMS
- Balance check SMS
- Non-payment SMS (any sender the parser doesn't recognize)

## 🛠️ Troubleshooting

### Webhook returns 401 Unauthorized
- Token mismatch. Re-check `SMS_WEBHOOK_TOKEN` in `.env`
- Make sure the app sends it as: `Authorization: Bearer <token>` header
- Or as query string: `?token=<token>`

### Webhook returns 200 but matched=false
- Check Laravel log for parsed data
- Make sure the customer placed an order with same amount + payment method
- Sender phone in SMS must match customer's phone at checkout (last 10 digits)

### SMS not being forwarded
- Check SMS Forwarder app — is the rule active?
- Did you grant SMS permission to the app?
- Test by sending a regular SMS to admin's phone — does the rule trigger?

### Server not reachable from phone
- Both phone and PC must be on same WiFi, OR
- Use [ngrok](https://ngrok.com) to expose localhost: `ngrok http 8000`
- Then use the ngrok URL in your SMS forwarder app

## 📞 Manual override

If auto-verify fails for any reason, admin can still:
1. Log into `/admin/orders`
2. Find the pending order
3. Click "Verify Payment" manually (existing flow still works!)

The auto-verify is an **addition** to manual verification, not a replacement. Both work side by side.

## 🧪 Testing the webhook manually

You can simulate an SMS webhook call without an actual phone using curl:

```bash
curl -X POST http://localhost:8000/api/sms-webhook \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "text": "You have received Tk 550.00 from 01711112222. TrxID: 8ABC123DEF. Fee Tk 0.00.",
    "sender": "16216"
  }'
```

Expected response (success):
```json
{
  "ok": true,
  "matched": true,
  "order_number": "ORD-ABC12345",
  "amount": 550.0,
  "provider": "bkash",
  "verified_at": "2024-01-15T10:30:00+00:00"
}
```

## 📁 Files added

| File | Purpose |
|---|---|
| `app/Services/SmsParserService.php` | Parses bKash/Nagad/Rocket SMS text → structured data |
| `app/Http/Controllers/Api/SmsWebhookController.php` | Receives webhook, calls parser, auto-verifies order |
| `app/Console/Commands/GenerateSmsToken.php` | Artisan command: `php artisan sms:generate-token` |
| `routes/api.php` | Registers `/api/sms-webhook` POST endpoint |
| `.env.example` | Documents `SMS_WEBHOOK_TOKEN` variable |

## 🎯 Cost comparison

| Approach | Setup cost | Monthly cost | Time to setup |
|---|---|---|---|
| **This SMS approach** | 0 TK | 0 TK | 5 minutes |
| bKash Merchant API | ~5000-10000 TK (KYC) | Per-transaction fee | 1-2 weeks |
| SSLCommerz | Registration fee | 2.5-4% per transaction | 3-5 days |
| Manual verification | 0 TK | 0 TK | 0 (but admin time) |

**Pick this SMS approach for**: zero cost, fastest setup, no customer friction.
**Pick bKash API later when**: business grows, you want 100% automation at scale.
