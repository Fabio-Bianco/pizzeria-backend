<?php

namespace App\Services;

use App\Models\Ingredient;
use Illuminate\Support\Facades\DB;

class IngredientService
{
    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<int, int>  $allergenIds
     */
    public function save(Ingredient $ingredient, array $attributes, array $allergenIds): Ingredient
    {
        DB::transaction(function () use ($ingredient, $attributes, $allergenIds): void {
            $ingredient->fill($attributes)->save();
            $ingredient->allergens()->sync($allergenIds);
        });

        return $ingredient;
    }

    public function delete(Ingredient $ingredient): void
    {
        DB::transaction(function () use ($ingredient): void {
            $ingredient->allergens()->detach();
            $ingredient->delete();
        });
    }
}
