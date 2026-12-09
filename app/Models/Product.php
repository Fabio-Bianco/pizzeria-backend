<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * @property-read Category $category
 */
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'notes',
        'price_cents',
        'image_path',
        'is_vegan',
        'format',
        'abv',
    ];

    protected static function booted(): void
    {
        static::saving(fn (Product $product) => $product->slug = Str::slug($product->name));
    }

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'is_vegan' => 'boolean',
            'abv' => 'float',
        ];
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsToMany<Ingredient, $this> */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class);
    }

    /** @return BelongsToMany<Allergen, $this> */
    public function allergens(): BelongsToMany
    {
        return $this->belongsToMany(Allergen::class);
    }

    /** @return Collection<int, Allergen> */
    public function allergenList(): Collection
    {
        return $this->ingredients
            ->flatMap(fn (Ingredient $ingredient) => $ingredient->allergens)
            ->merge($this->allergens)
            ->unique('id')
            ->sortBy('name')
            ->values();
    }
}
