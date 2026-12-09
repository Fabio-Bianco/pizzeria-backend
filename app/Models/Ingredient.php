<?php

namespace App\Models;

use Database\Factories\IngredientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Ingredient extends Model
{
    /** @use HasFactory<IngredientFactory> */
    use HasFactory;

    protected $fillable = ['name', 'is_tomato'];

    protected static function booted(): void
    {
        static::saving(fn (Ingredient $ingredient) => $ingredient->slug = Str::slug($ingredient->name));
    }

    protected function casts(): array
    {
        return [
            'is_tomato' => 'boolean',
        ];
    }

    /** @return BelongsToMany<Allergen, $this> */
    public function allergens(): BelongsToMany
    {
        return $this->belongsToMany(Allergen::class);
    }
}
