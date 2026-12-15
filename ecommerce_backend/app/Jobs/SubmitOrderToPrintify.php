<?php

namespace App\Jobs;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\PrintifyService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class SubmitOrderToPrintify implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 60, 300];

    public function __construct(public readonly int $orderId) {}

    public function handle(PrintifyService $printifyService): void
    {
        $order = Order::query()->with('items')->findOrFail($this->orderId);

        if ($order->status !== OrderStatus::Paid || $order->printify_order_id) {
            return;
        }

        $payload = [
            'external_id' => $order->external_id,
            'label' => $order->label,
            'line_items' => $order->items->map(fn ($item): array => [
                'product_id' => $item->product_id,
                'variant_id' => ctype_digit($item->printify_variant_id) ? (int) $item->printify_variant_id : $item->printify_variant_id,
                'quantity' => $item->quantity,
                'external_id' => $item->external_id,
            ])->all(),
            'shipping_method' => $order->shipping_method,
            'is_printify_express' => $order->is_printify_express,
            'is_economy_shipping' => $order->is_economy_shipping,
            'send_shipping_notification' => $order->send_shipping_notification,
            'address_to' => $order->address_to,
        ];

        if (config('services.printify.dry_run')) {
            Log::info('Printify order dry run; no order was submitted.', [
                'order_id' => $order->id,
                'external_id' => $order->external_id,
                'line_items' => $payload['line_items'],
            ]);
            $order->events()->create([
                'type' => 'printify_dry_run',
                'from_status' => $order->status->value,
                'to_status' => $order->status->value,
                'payload' => ['submitted' => false, 'dry_run' => true],
            ]);

            return;
        }

        $response = $printifyService->createOrder($payload);
        $printifyOrderId = data_get($response, 'id');

        if (! $printifyOrderId) {
            throw new RuntimeException('Printify did not return an order ID.');
        }

        $order->update(['printify_order_id' => (string) $printifyOrderId]);
        $order->transitionTo(OrderStatus::Processing, ['printify_order_id' => (string) $printifyOrderId]);
    }

    public function failed(?Throwable $exception): void
    {
        $order = Order::query()->find($this->orderId);

        if ($order) {
            $order->events()->create([
                'type' => 'printify_submission_failed',
                'from_status' => $order->status?->value,
                'to_status' => $order->status?->value,
                'payload' => ['message' => $exception?->getMessage()],
            ]);
        }
    }
}
