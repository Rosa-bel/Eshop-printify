<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Jobs\SubmitOrderToPrintify;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderPaymentService
{
    public function markPaymentValidated(Order $order, string $provider, string $providerPaymentId): Order
    {
        $shouldQueue = DB::transaction(function () use ($order, $provider, $providerPaymentId): bool {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status === OrderStatus::Paid) {
                return false;
            }

            if ($lockedOrder->status !== OrderStatus::Pending) {
                abort(409, 'Only pending orders can be marked as paid.');
            }

            $payment = $lockedOrder->payments()->where('status', PaymentStatus::Pending->value)->latest()->first();
            $payment ??= $lockedOrder->payments()->make();
            $payment->fill([
                'provider' => $provider,
                'provider_payment_id' => $providerPaymentId,
                'status' => PaymentStatus::Paid,
                'amount' => $lockedOrder->total,
                'currency' => $lockedOrder->currency,
                'paid_at' => now(),
            ])->save();
            $lockedOrder->transitionTo(OrderStatus::Paid, ['provider' => $provider]);

            return true;
        });

        if ($shouldQueue) {
            SubmitOrderToPrintify::dispatch($order->id)->afterCommit();
        }

        return $order->fresh(['items', 'payments']);
    }
}
