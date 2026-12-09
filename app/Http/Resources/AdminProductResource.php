<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;

/** @mixin Product */
class AdminProductResource extends ProductResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'category' => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'section' => $this->category->section,
            ],
            'manual_allergens' => AllergenResource::collection($this->allergens->sortBy('name')->values()),
        ];
    }
}
