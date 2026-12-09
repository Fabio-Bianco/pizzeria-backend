<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IngredientRequest;
use App\Http\Resources\IngredientResource;
use App\Models\Ingredient;
use App\Services\IngredientService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class IngredientController extends Controller
{
    public function __construct(private readonly IngredientService $ingredients) {}

    public function index(): AnonymousResourceCollection
    {
        return IngredientResource::collection(Ingredient::query()->with('allergens')->orderBy('name')->get());
    }

    public function store(IngredientRequest $request): IngredientResource
    {
        return $this->save($request, new Ingredient);
    }

    public function show(Ingredient $ingredient): IngredientResource
    {
        return new IngredientResource($ingredient->load('allergens'));
    }

    public function update(IngredientRequest $request, Ingredient $ingredient): IngredientResource
    {
        return $this->save($request, $ingredient);
    }

    public function destroy(Ingredient $ingredient): Response
    {
        $this->ingredients->delete($ingredient);

        return response()->noContent();
    }

    private function save(IngredientRequest $request, Ingredient $ingredient): IngredientResource
    {
        $ingredient = $this->ingredients->save(
            $ingredient,
            $request->safe()->except('allergen_ids'),
            $request->validated('allergen_ids'),
        );

        return new IngredientResource($ingredient->load('allergens'));
    }
}
