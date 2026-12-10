<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'printify_variant_id', 'quantity', 'unit_price', 'image_url'];

    public function order(): BelongsTo
    {

        return $this->belongsTo(Order::class);
    }
}
