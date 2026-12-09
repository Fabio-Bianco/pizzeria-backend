<?php

namespace App\Http\Resources;

use App\Enums\MenuSection;
use App\Models\Allergen;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class MenuResource extends JsonResource
{
    /**
     * @param  Collection<int, Category>  $categories
     * @param  Collection<int, Allergen>  $allergens
     */
    public function __construct(
        private readonly Collection $categories,
        private readonly Collection $allergens,
    ) {
        parent::__construct(null);
    }

    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'sections' => collect(MenuSection::cases())
                ->map(fn (MenuSection $section): array => [
                    'section' => $section,
                    'categories' => $this->categories
                        ->filter(fn (Category $category): bool => $category->section === $section)
                        ->map(fn (Category $category): array => [
                            'id' => $category->id,
                            'name' => $category->name,
                            'slug' => $category->slug,
                            'is_white' => $category->is_white,
                            'products' => ProductResource::collection($category->products),
                        ])
                        ->values(),
                ])
                ->filter(fn (array $section): bool => $section['categories']->isNotEmpty())
                ->values(),
            'allergens' => AllergenResource::collection($this->allergens),
        ];
    }
}
