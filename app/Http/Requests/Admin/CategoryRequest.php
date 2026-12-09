<?php

namespace App\Http\Requests\Admin;

use App\Enums\MenuSection;
use App\Models\Category;
use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CategoryRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'section' => ['required', Rule::enum(MenuSection::class)],
            'name' => ['required', 'string', 'max:100', new UniqueSlug(Category::class, $this->category())],
            'is_white' => ['required', 'boolean'],
            'position' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /** @return array<int, callable(Validator): void> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $category = $this->category();

            if ($category === null || $validator->errors()->isNotEmpty()) {
                return;
            }

            if ($this->boolean('is_white') && $category->products()->whereRelation('ingredients', 'is_tomato', true)->exists()) {
                $validator->errors()->add('is_white', 'The category has products containing tomato.');
            }

            $hasBeverageFields = $category->products()
                ->where(fn ($query) => $query->whereNotNull('format')->orWhereNotNull('abv'))
                ->exists();

            if ($this->input('section') !== MenuSection::Beverages->value && $hasBeverageFields) {
                $validator->errors()->add('section', 'The category has products with beverage-only fields.');
            }
        }];
    }

    private function category(): ?Category
    {
        $category = $this->route('category');

        return $category instanceof Category ? $category : null;
    }
}
