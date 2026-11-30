<?php

namespace App\Console\Commands;

use App\Models\PaymentSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateSmsToken extends Command
{
    protected $signature = 'sms:generate-token {--rotate : Force generate a new token even if one exists}';
    protected $description = 'Generate (or rotate) the SMS webhook security token and write it to .env';

    public function handle(): int
    {
        $envPath = base_path('.env');
        $existing = env('SMS_WEBHOOK_TOKEN') ?: PaymentSetting::get('sms_webhook_token');

        if ($existing && !$this->option('rotate')) {
            $this->info('SMS webhook token already exists:');
            $this->line('');
            $this->line('  Token: ' . $existing);
            $this->line('  Webhook URL: ' . config('app.url') . '/api/sms-webhook');
            $this->line('');
            $this->warn('To generate a new token, run: php artisan sms:generate-token --rotate');
            return self::SUCCESS;
        }

        // Generate a secure random token
        $token = Str::random(40);

        // Write to .env file
        if (file_exists($envPath)) {
            $content = file_get_contents($envPath);

            if (str_contains($content, 'SMS_WEBHOOK_TOKEN=')) {
                // Update existing
                $content = preg_replace(
                    '/^SMS_WEBHOOK_TOKEN=.*/m',
                    'SMS_WEBHOOK_TOKEN=' . $token,
                    $content
                );
            } else {
                // Append new
                $content .= "\n# SMS Auto-Verify Webhook Token\nSMS_WEBHOOK_TOKEN=" . $token . "\n";
            }

            file_put_contents($envPath, $content);
        }

        // Also persist in DB (fallback if .env not writable)
        PaymentSetting::updateOrCreate(
            ['key' => 'sms_webhook_token'],
            [
                'label_en'        => 'SMS Webhook Token',
                'label_bn'        => 'SMS Webhook টোকেন',
                'value'           => $token,
                'group'           => 'security',
                'is_active'       => true,
                'sort_order'      => 0,
            ]
        );

        // Clear config cache so env() picks up the new value
        $this->call('config:clear');

        $this->info('✓ SMS webhook token generated successfully!');
        $this->line('');
        $this->info('Your webhook configuration:');
        $this->line('');
        $this->line('  Token:       ' . $token);
        $this->line('  Webhook URL: ' . config('app.url') . '/api/sms-webhook');
        $this->line('');
        $this->info('In your SMS Forwarder app, set:');
        $this->line('  Header: Authorization: Bearer ' . $token);
        $this->line('');
        $this->warn('Save this token — it is required to authenticate webhook calls.');
        $this->info('See SMS-AUTO-VERIFY.md for full setup instructions.');

        return self::SUCCESS;
    }
}
