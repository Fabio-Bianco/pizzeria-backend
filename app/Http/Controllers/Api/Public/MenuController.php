<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuResource;
use App\Models\Allergen;
use App\Models\Category;

class MenuController extends Controller
{
    public function __invoke(): MenuResource
    {
        $categories = Category::query()
            ->whereHas('products')
            ->with([
                'products' => fn ($query) => $query->orderBy('name'),
                'products.ingredients.allergens',
                'products.allergens',
            ])
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        return new MenuResource($categories, Allergen::query()->orderBy('name')->get());
    }
}
