<?php

namespace App\Models;

use App\Enums\MenuSection;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property MenuSection $section
 */
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected $fillable = ['section', 'name', 'is_white', 'position'];

    protected static function booted(): void
    {
        static::saving(fn (Category $category) => $category->slug = Str::slug($category->name));
    }

    protected function casts(): array
    {
        return [
            'section' => MenuSection::class,
            'is_white' => 'boolean',
            'position' => 'integer',
        ];
    }

    /** @return HasMany<Product, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
