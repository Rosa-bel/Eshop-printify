<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// app/Models/OrderEvent.php
class OrderEvent extends Model
{
    protected $fillable = ['order_id', 'type', 'from_status', 'to_status', 'payload'];

    protected $casts = ['payload' => 'array'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
