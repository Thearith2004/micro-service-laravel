<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'compare_at_price' => $this->compare_at_price,
            'cost' => $this->when($request->user()?->isAdmin(), $this->cost),
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'is_active' => $this->is_active,
            'featured' => $this->featured,
            'weight' => $this->weight,
            'weight_unit' => $this->weight_unit,
            'requires_shipping' => $this->requires_shipping,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            
            // Relationships
            'category' => new CategoryResource($this->whenLoaded('category')),
            'images' => ProductImageResource::collection($this->whenLoaded('images')),
            'primary_image' => new ProductImageResource($this->whenLoaded('primaryImage')),
            'inventory' => new InventoryResource($this->whenLoaded('inventory')),
            
            // Computed attributes
            'average_rating' => $this->when(
                $this->relationLoaded('reviews'),
                fn() => $this->average_rating
            ),
            'reviews_count' => $this->when(
                $this->relationLoaded('reviews'),
                fn() => $this->reviews_count
            ),
            'in_stock' => $this->when(
                $this->relationLoaded('inventory'),
                fn() => $this->isInStock()
            ),
            
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
