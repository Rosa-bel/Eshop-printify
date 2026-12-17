<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Psr\Http\Message\StreamInterface;
use Srmklive\PayPal\Exceptions\PayPalApiException;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalService
{
    /**
     * @return array<string, mixed>|StreamInterface|string
     */
    public function createOrder(
        string $amount,
        string $returnUrl,
        string $cancelUrl,
        ?string $currency = null,
    ): array|StreamInterface|string {
        return $this->provider()->createOrder([
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => $currency ?? (string) config('paypal.currency', 'USD'),
                    'value' => $amount,
                ],
            ]],
            'application_context' => [
                'return_url' => $returnUrl,
                'cancel_url' => $cancelUrl,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>|StreamInterface|string
     */
    public function captureOrder(string $orderId): array|StreamInterface|string
    {
        try {
            return $this->provider()->capturePaymentOrder($orderId);
        } catch (PayPalApiException $exception) {
            Log::error('PayPal captureOrder API error', [
                'paypal_order_id' => $orderId,
                'http_status' => $exception->getHttpStatus(),
                'response' => $exception->getPayPalError(),
            ]);

            throw $exception;
        }
    }

    /**
     * @param  list<string>  $fields
     * @return array<string, mixed>|StreamInterface|string
     */
    public function getOrder(string $orderId, array $fields = []): array|StreamInterface|string
    {
        return $this->provider()->showOrderDetails($orderId, $fields);
    }

    private function provider(): PayPalClient
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        return $provider;
    }
}
