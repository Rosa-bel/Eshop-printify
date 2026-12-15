<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrintifyProductDetailsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $images = collect($this['images'] ?? []);
        $defaultImage = $images->firstWhere('is_default', true);
        $imageUrls = $images->pluck('src')->filter()->values();
        $defaultImageUrl = data_get($defaultImage, 'src');

        if ($defaultImageUrl) {
            $imageUrls = collect([$defaultImageUrl])
                ->concat($imageUrls->reject(fn (string $image): bool => $image === $defaultImageUrl))
                ->values();
        }

        return [
            'id' => $this['id'],
            'title' => $this['title'],
            'description' => $this['description'] ?? null,
            'variants' => collect($this['variants'] ?? [])
                ->where('is_enabled', true)
                ->where('is_available', true)
                ->map(fn (array $variant): array => [
                    'id' => $variant['id'],
                    'title' => $variant['title'] ?? '',
                    'price' => is_numeric($variant['price'] ?? null) ? $variant['price'] / 100 : null,
                ])
                ->values(),
            'images' => $imageUrls,
        ];
    }
}
