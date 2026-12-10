<?php

// app/Models/Payment.php
use App\Enums\PaymentStatus;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'provider', 'provider_payment_id', 'status',
        'amount', 'currency', 'failure_reason', 'paid_at',
    ];

    protected $casts = [
        'status' => PaymentStatus::class,
        'paid_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
