<?php

namespace App\Http\Resources;

use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** @mixin Product */
class ProductResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'notes' => $this->notes,
            'price_cents' => $this->price_cents,
            'image_url' => $this->image_path === null ? null : Storage::disk('public')->url($this->image_path),
            'is_vegan' => $this->is_vegan,
            'format' => $this->format,
            'abv' => $this->abv,
            'ingredients' => $this->ingredients
                ->sortBy('name')
                ->map(fn (Ingredient $ingredient): array => ['id' => $ingredient->id, 'name' => $ingredient->name])
                ->values(),
            'allergens' => AllergenResource::collection($this->allergenList()),
        ];
    }
}
