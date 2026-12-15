<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'external_id', 'label', 'status', 'currency', 'subtotal',
        'shipping_cost', 'tax', 'total', 'shipping_method', 'is_printify_express',
        'is_economy_shipping', 'send_shipping_notification', 'address_to',
        'printify_order_id', 'tracking_number', 'tracking_url',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'address_to' => 'array',
        'is_printify_express' => 'boolean',
        'is_economy_shipping' => 'boolean',
        'send_shipping_notification' => 'boolean',
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(OrderEvent::class);
    }

    public function transitionTo(OrderStatus $to, array $payload = []): void
    {
        $from = $this->status;
        $this->update(['status' => $to]);

        $this->events()->create([
            'type' => 'status_changed',
            'from_status' => $from?->value,
            'to_status' => $to->value,
            'payload' => $payload,
        ]);
    }
}
