<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'external_id' => $this->external_id,
            'label' => $this->label,
            'status' => $this->status?->value,
            'payment_status' => $this->whenLoaded('payments', fn () => $this->payments->sortByDesc('id')->first()?->status?->value),
            'currency' => $this->currency,
            'subtotal' => (float) $this->subtotal,
            'shipping_cost' => (float) $this->shipping_cost,
            'tax' => (float) $this->tax,
            'total' => (float) $this->total,
            'address_to' => $this->address_to,
            'printify_order_id' => $this->printify_order_id,
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item): array => [
                'product_id' => $item->product_id,
                'title' => $item->product_title,
                'variant_id' => $item->printify_variant_id,
                'variant' => $item->variant_title,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'image' => $item->image_url,
            ])),
            'created_at' => $this->created_at,
        ];
    }
}
