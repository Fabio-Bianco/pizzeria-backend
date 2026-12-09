<?php

namespace App\Http\Requests\Admin;

use App\Models\Ingredient;
use App\Models\Product;
use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class IngredientRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', new UniqueSlug(Ingredient::class, $this->ingredient())],
            'is_tomato' => ['required', 'boolean'],
            'allergen_ids' => ['present', 'array'],
            'allergen_ids.*' => ['integer', 'distinct', 'exists:allergens,id'],
        ];
    }

    /** @return array<int, callable(Validator): void> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $ingredient = $this->ingredient();

            if ($ingredient === null || ! $this->boolean('is_tomato') || $validator->errors()->isNotEmpty()) {
                return;
            }

            $usedOnWhitePizza = Product::query()
                ->whereRelation('ingredients', 'ingredients.id', $ingredient->id)
                ->whereRelation('category', 'is_white', true)
                ->exists();

            if ($usedOnWhitePizza) {
                $validator->errors()->add('is_tomato', 'The ingredient is used by products in a white category.');
            }
        }];
    }

    private function ingredient(): ?Ingredient
    {
        $ingredient = $this->route('ingredient');

        return $ingredient instanceof Ingredient ? $ingredient : null;
    }
}
