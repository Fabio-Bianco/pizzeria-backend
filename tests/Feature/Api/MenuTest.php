<?php

use App\Models\Category;
use App\Models\Product;

beforeEach(fn () => $this->seed());

it('returns the full menu contract', function () {
    $response = $this->getJson('/api/v1/menu')->assertOk();

    $response->assertJsonStructure([
        'data' => [
            'sections' => [['section', 'categories' => [['id', 'name', 'slug', 'is_white', 'products' => [[
                'id', 'name', 'slug', 'description', 'notes', 'price_cents', 'image_url', 'is_vegan', 'format', 'abv',
                'ingredients' => [['id', 'name']],
                'allergens' => [['id', 'code', 'name']],
            ]]]]]],
            'allergens' => [['id', 'code', 'name']],
        ],
    ]);

    expect($response->json('data.sections.*.section'))->toBe(['pizzas', 'appetizers', 'desserts', 'beverages'])
        ->and($response->json('data.allergens'))->toHaveCount(14);

    $products = collect($response->json('data.sections.*.categories.*.products.*'));
    $products->each(fn (array $product) => expect($product['price_cents'])->toBeInt()
        ->and($product)->toHaveKeys(['allergens', 'ingredients']));
});

it('gives every pizza gluten and merges manual allergens', function () {
    $response = $this->getJson('/api/v1/menu')->assertOk();

    collect($response->json('data.sections.0.categories.*.products.*'))
        ->each(fn (array $pizza) => expect(array_column($pizza['allergens'], 'code'))->toContain('gluten'));

    $beer = collect($response->json('data.sections.3.categories.*.products.*'))->firstWhere('slug', 'birra-chiara');
    expect(array_column($beer['allergens'], 'code'))->toBe(['gluten'])
        ->and($beer['abv'])->toBe(4.8)
        ->and($beer['format'])->toBe('0,33 L');
});

it('excludes empty categories', function () {
    Category::factory()->create(['name' => 'Vuota']);

    $slugs = collect($this->getJson('/api/v1/menu')->json('data.sections.*.categories.*.slug'));

    expect($slugs)->not->toContain('vuota');
});

it('returns image urls for products with an image', function () {
    Product::query()->where('slug', 'margherita')->update(['image_path' => 'products/margherita.jpg']);

    $margherita = collect($this->getJson('/api/v1/menu')->json('data.sections.0.categories.0.products'))->firstWhere('slug', 'margherita');

    expect($margherita['image_url'])->toEndWith('/storage/products/margherita.jpg');
});
