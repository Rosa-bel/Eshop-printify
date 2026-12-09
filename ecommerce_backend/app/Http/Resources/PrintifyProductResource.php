<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrintifyProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    $variants = collect($this['variants'])
        ->where('is_enabled', true)
        ->where('is_available', true);

    return [
        'id' => $this['id'],
        'title' => $this['title'],
        'description' => $this['description'],
        'safety_information' => $this['safety_information'] ?? null,
        'images' => collect($this['images'])->pluck('src'),
        'options' => $this['options'],
        'variants' => $variants->map(fn ($v) => [
            'id' => $v['id'],
            'title' => $v['title'],
            'price' => $v['price'] / 100,
        ])->values(),
    ];
}
}
