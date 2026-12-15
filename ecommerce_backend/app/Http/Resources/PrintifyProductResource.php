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
        $allVariants = collect($this['variants'] ?? []);
        $variants = $allVariants
            ->where('is_enabled', true)
            ->where('is_available', true);

        $images = collect($this['images'] ?? []);
        $defaultImage = $images->firstWhere('is_default', true);
        $mainImage = data_get($defaultImage, 'src')
            ?? data_get($images->first(), 'src');
        $prices = $variants->pluck('price')->filter(fn ($price) => is_numeric($price));
        $lowestPrice = $prices->isNotEmpty() ? $prices->min() / 100 : null;
        $highestPrice = $prices->isNotEmpty() ? $prices->max() / 100 : null;

        $resource = [
            'id' => $this['id'],
            'title' => $this['title'],
            'main_image' => $mainImage,
            'available' => $variants->isNotEmpty(),
            'availability' => $variants->isNotEmpty() ? 'in_stock' : 'sold_out',
            'price' => [
                'lowest' => $lowestPrice,
                'highest' => $highestPrice,
                'currency' => config('services.printify.currency', 'USD'),
            ],
        ];

        if ($request->user()) {
            $resource += [
                'description' => $this['description'] ?? null,
                'images' => $images->pluck('src')->filter()->values(),
                'options' => $this['options'] ?? [],
                'variants' => $variants->map(fn ($variant) => [
                    'id' => $variant['id'],
                    'title' => $variant['title'] ?? '',
                    'price' => is_numeric($variant['price'] ?? null) ? $variant['price'] / 100 : null,
                    'options' => $variant['options'] ?? [],
                    'sku' => $variant['sku'] ?? null,
                ])->values(),
            ];
        }

        return $resource;
    }
}
