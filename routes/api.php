<?php

use Illuminate\Support\Facades\Route;

// SMS Auto-Verify Webhook (called from admin's phone SMS-forwarder app)
Route::post('/sms-webhook', [App\Http\Controllers\Api\SmsWebhookController::class, 'receive']);

// Public test endpoint (disabled in production)
Route::get('/sms-webhook/ping', function () {
    return response()->json(['ok' => true, 'service' => 'Honey Nut Sell SMS Webhook', 'time' => now()]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
