<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Http\Resources\PrintifyProductDetailsResource;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateOrderService
{
    public function __construct(private readonly PrintifyService $printifyService) {}

    /** @param array<string, mixed> $validated */
    public function create(User $user, array $validated, string $origin = 'api'): Order
    {
        $products = [];
        $orderItems = [];
        $subtotal = 0.0;

        foreach ($validated['line_items'] as $index => $lineItem) {
            $productId = (string) $lineItem['product_id'];
            $products[$productId] ??= $this->printifyService->getProduct($productId);
            $productDetails = (new PrintifyProductDetailsResource($products[$productId]))->resolve(request());
            $variant = collect($productDetails['variants'])->first(
                fn (array $availableVariant): bool => (string) $availableVariant['id'] === (string) $lineItem['variant_id']
            );

            if (! $variant || ! is_numeric($variant['price'])) {
                throw ValidationException::withMessages([
                    "line_items.{$index}.variant_id" => 'This product variant is unavailable or has no current price.',
                ]);
            }

            $unitPrice = round((float) $variant['price'], 2);
            $quantity = (int) $lineItem['quantity'];
            $subtotal += $unitPrice * $quantity;
            $orderItems[] = [
                'product_id' => $productId,
                'product_title' => $productDetails['title'],
                'printify_variant_id' => (string) $variant['id'],
                'variant_title' => $variant['title'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'image_url' => collect($productDetails['images'])->first(),
                'external_id' => (string) Str::uuid(),
            ];
        }

        $subtotal = round($subtotal, 2);
        $shippingCost = 0.0;
        $tax = 0.0;
        $currency = strtoupper(config('services.printify.currency', 'USD'));
        $externalId = (string) Str::uuid();
        $addressTo = $validated['address_to'];
        $addressTo['country'] = strtoupper($addressTo['country']);
        $addressTo['region'] ??= '';
        $addressTo['address2'] ??= '';

        return DB::transaction(function () use ($user, $validated, $addressTo, $orderItems, $subtotal, $shippingCost, $tax, $currency, $externalId, $origin): Order {
            $order = Order::create([
                'user_id' => $user->id,
                'external_id' => $externalId,
                'label' => 'ORDER-'.Str::upper(Str::substr(str_replace('-', '', $externalId), 0, 8)),
                'status' => 'pending',
                'currency' => $currency,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax' => $tax,
                'total' => $subtotal + $shippingCost + $tax,
                'shipping_method' => $validated['shipping_method'] ?? 1,
                'is_printify_express' => $validated['is_printify_express'] ?? false,
                'is_economy_shipping' => $validated['is_economy_shipping'] ?? false,
                'send_shipping_notification' => $validated['send_shipping_notification'] ?? false,
                'address_to' => $addressTo,
            ]);

            $order->items()->createMany($orderItems);
            $order->payments()->create([
                'status' => PaymentStatus::Pending,
                'amount' => $order->total,
                'currency' => $currency,
            ]);
            $order->events()->create([
                'type' => 'order_created',
                'to_status' => 'pending',
                'payload' => ['origin' => $origin, 'payment_status' => 'pending'],
            ]);

            return $order->load(['items', 'payments']);
        });
    }
}
