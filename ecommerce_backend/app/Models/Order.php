<?php

namespace App\Models;

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'status', 'currency', 'subtotal', 'shipping_cost',
        'tax', 'total', 'shipping_address', 'printify_order_id',
        'tracking_number', 'tracking_url',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'shipping_address' => 'array',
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

    public function transitionTo(OrderStatus $to, $payload = []): void
    {
        $from = $this->status;
        $this->update(['status' => $to]);

        $this->events()->create([
            'type' => 'status_changed',
            'from_status' => $from->value,
            'to_status' => $to->value,
            'payload' => $payload,
        ]);
    }
}
