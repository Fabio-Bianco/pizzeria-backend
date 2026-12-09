<?php

namespace App\Http\Requests\Admin;

use App\Enums\MenuSection;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150', new UniqueSlug(Product::class, $product instanceof Product ? $product : null)],
            'description' => ['present', 'nullable', 'string', 'max:1000'],
            'notes' => ['present', 'nullable', 'string', 'max:255'],
            'price_cents' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_vegan' => ['required', 'boolean'],
            'format' => ['present', 'nullable', 'string', 'max:50'],
            'abv' => ['present', 'nullable', 'numeric', 'between:0,99.9'],
            'ingredient_ids' => ['present', 'array'],
            'ingredient_ids.*' => ['integer', 'distinct', 'exists:ingredients,id'],
            'allergen_ids' => ['present', 'array'],
            'allergen_ids.*' => ['integer', 'distinct', 'exists:allergens,id'],
        ];
    }

    /** @return array<int, callable(Validator): void> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $category = Category::query()->findOrFail($this->integer('category_id'));

            if ($category->section !== MenuSection::Beverages) {
                foreach (['format', 'abv'] as $field) {
                    if ($this->filled($field)) {
                        $validator->errors()->add($field, 'The field is allowed only for beverages.');
                    }
                }
            }

            $hasTomato = Ingredient::query()
                ->whereKey($this->array('ingredient_ids'))
                ->where('is_tomato', true)
                ->exists();

            if ($category->is_white && $hasTomato) {
                $validator->errors()->add('ingredient_ids', 'A white pizza cannot contain tomato.');
            }
        }];
    }
}
