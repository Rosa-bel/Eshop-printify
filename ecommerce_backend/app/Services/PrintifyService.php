<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PrintifyService
{
    private function client(): PendingRequest
    {
        return Http::baseUrl(rtrim(config('services.printify.base_url', 'https://api.printify.com/v1'), '/'))
            ->withToken(config('services.printify.token'))
            ->withHeaders(['User-Agent' => 'Laravel Printify integration'])
            ->acceptJson()
            ->timeout(15);
    }

    public function getProducts(int $page = 1, int $limit = 24): array
    {
        $shopId = config('services.printify.shop_id');

        if (blank($shopId)) {
            throw new RuntimeException('Printify shop ID is not configured. Set PRINTIFY_SHOP_ID in your .env file.');
        }

        return $this->client()
            ->get("shops/{$shopId}/products.json", ['limit' => $limit, 'page' => $page])
            ->throw()
            ->json();
    }

    public function getProduct(string $productId): array
    {
        $shopId = config('services.printify.shop_id');

        if (blank($shopId)) {
            throw new RuntimeException('Printify shop ID is not configured. Set PRINTIFY_SHOP_ID in your .env file.');
        }

        return $this->client()
            ->get("shops/{$shopId}/products/{$productId}.json")
            ->throw()
            ->json();
    }

    public function createOrder(array $payload): array
    {
        $shopId = config('services.printify.shop_id');

        if (blank($shopId)) {
            throw new RuntimeException('Printify shop ID is not configured. Set PRINTIFY_SHOP_ID in your .env file.');
        }

        return $this->client()
            ->post("shops/{$shopId}/orders.json", $payload)
            ->throw()
            ->json();
    }
}
