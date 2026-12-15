<?php

namespace App\Services;

use Psr\Http\Message\StreamInterface;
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
        return $this->provider()->capturePaymentOrder($orderId);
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
