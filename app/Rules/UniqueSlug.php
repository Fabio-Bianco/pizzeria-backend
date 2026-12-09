<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UniqueSlug implements ValidationRule
{
    /** @param  class-string<Model>  $model */
    public function __construct(
        private readonly string $model,
        private readonly ?Model $ignore = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        $taken = $this->model::query()
            ->where('slug', Str::slug($value))
            ->when($this->ignore, fn ($query, Model $ignore) => $query->whereKeyNot($ignore->getKey()))
            ->exists();

        if ($taken) {
            $fail('validation.unique')->translate();
        }
    }
}
