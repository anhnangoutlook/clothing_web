<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'sku' => $this->sku,
            'price' => $this->price,
            'discount_price' => $this->hasActiveDiscount() ? $this->effectivePrice() : null,
            'discount_enabled' => $this->discount_enabled,
            'effective_price' => $this->effectivePrice(),
            'stock' => $this->stock,
            'description' => $this->description,
            'image' => $this->image === null
                ? null
                : (Str::startsWith($this->image, ['http://', 'https://'])
                    ? $this->image
                    : url(Storage::disk('public')->url($this->image))),
            'gender' => $this->gender,
            'sizes' => $this->sizes,
            'colors' => $this->colors,
            'category' => $this->whenLoaded('category'),
            'variants' => $this->whenLoaded('variants'),
        ];
    }
}
