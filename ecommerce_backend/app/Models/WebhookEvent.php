<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteProduct extends Model
{
    protected $fillable = ['user_id', 'printify_product_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
