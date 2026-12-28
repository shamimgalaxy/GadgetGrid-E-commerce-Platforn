<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class SslCommerzService
{
    /** Returns the gateway page URL, or null if the session could not be created. */
    public function createSession(Order $order, ?string $methods = null): ?string
    {
        try {
            $response = Http::asForm()->timeout(30)->post($this->baseUrl() . '/gwprocess/v4/api.php', [
                'store_id'         => config('sslcommerz.apiCredentials.store_id'),
                'store_passwd'     => config('sslcommerz.apiCredentials.store_password'),
                'total_amount'     => $order->total,
                'currency'         => 'BDT',
                'tran_id'          => $order->transaction_id,
                'multi_card_name'  => $methods,
                'success_url'      => route('payment.success'),
                'fail_url'         => route('payment.fail'),
                'cancel_url'       => route('payment.cancel'),
                'ipn_url'          => route('payment.ipn'),
                'cus_name'         => $order->name,
                'cus_email'        => $order->email ?: 'noreply@gadgetgrid.test',
                'cus_phone'        => $order->phone,
                'cus_add1'         => $order->address ?: 'Not provided',
                'cus_city'         => $order->city ?: 'Dhaka',
                'cus_postcode'     => $order->post_code ?: '1000',
                'cus_country'      => 'Bangladesh',
                'shipping_method'  => 'NO',
                'product_name'     => 'GadgetGrid Order #' . $order->id,
                'product_category' => 'Gadgets',
                'product_profile'  => 'general',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }

        if ($response->json('status') !== 'SUCCESS') {
            logger()->warning('SSLCommerz session failed', ['reason' => $response->json('failedreason')]);

            return null;
        }

        return $response->json('GatewayPageURL') ?: null;
    }

    /** Confirms with SSLCommerz that this order was really paid in full. */
    public function isPaid(Order $order, string $valId): bool
    {
        $response = Http::timeout(30)->get($this->baseUrl() . '/validator/api/validationserverAPI.php', [
            'val_id'       => $valId,
            'store_id'     => config('sslcommerz.apiCredentials.store_id'),
            'store_passwd' => config('sslcommerz.apiCredentials.store_password'),
            'format'       => 'json',
        ]);

        return in_array($response->json('status'), ['VALID', 'VALIDATED'], true)
            && $response->json('tran_id') === $order->transaction_id
            && $response->json('currency_type') === 'BDT'
            && abs((float) $response->json('currency_amount') - (float) $order->total) < 0.01;
    }

    private function baseUrl(): string
    {
        return config('sslcommerz.apiDomain');
    }
}