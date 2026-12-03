<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function send(string $phone, string $message): bool
    {
        // Local development: read the code from storage/logs/laravel.log
        if (app()->environment('local')) {
            Log::info("SMS to {$phone}: {$message}");

            return true;
        }

        if (! config('services.sms.url')) {
            Log::error('SMS gateway is not configured (SMS_API_URL is empty).');

            return false;
        }

        // Field names differ by provider. Match these to your gateway's docs.
        $response = Http::asForm()->timeout(10)->post(config('services.sms.url'), [
            'api_key'  => config('services.sms.key'),
            'senderid' => config('services.sms.sender'),
            'number'   => $phone,
            'message'  => $message,
        ]);

        if (! $response->successful()) {
            Log::error('SMS send failed', ['status' => $response->status(), 'body' => $response->body()]);
        }

        return $response->successful();
    }
}