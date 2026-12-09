<?php

use App\Models\Allergen;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use Database\Seeders\AllergenSeeder;

beforeEach(function () {
    $this->seed(AllergenSeeder::class);
    $this->actingAs(admin());
    $this->pizzas = Category::factory()->create(['name' => 'Rosse']);
});

function productPayload(array $overrides = []): array
{
    return [
        'category_id' => test()->pizzas->id,
        'name' => 'Margherita',
        'description' => 'Pomodoro e mozzarella.',
        'notes' => null,
        'price_cents' => 650,
        'is_vegan' => false,
        'format' => null,
        'abv' => null,
        'ingredient_ids' => [],
        'allergen_ids' => [],
        ...$overrides,
    ];
}

it('creates a product and returns the admin contract', function () {
    $mozzarella = Ingredient::factory()->create(['name' => 'Mozzarella']);
    $mozzarella->allergens()->attach($milk = Allergen::query()->where('code', 'milk')->value('id'));
    $gluten = Allergen::query()->where('code', 'gluten')->value('id');

    $response = $this->postJson('/api/v1/admin/products', productPayload([
        'ingredient_ids' => [$mozzarella->id],
        'allergen_ids' => [$gluten],
    ]))->assertCreated();

    $response->assertExactJson(['data' => [
        'id' => $response->json('data.id'),
        'name' => 'Margherita',
        'slug' => 'margherita',
        'description' => 'Pomodoro e mozzarella.',
        'notes' => null,
        'price_cents' => 650,
        'image_url' => null,
        'is_vegan' => false,
        'format' => null,
        'abv' => null,
        'ingredients' => [['id' => $mozzarella->id, 'name' => 'Mozzarella']],
        'allergens' => [
            ['id' => $gluten, 'code' => 'gluten', 'name' => 'Glutine'],
            ['id' => $milk, 'code' => 'milk', 'name' => 'Latte'],
        ],
        'category' => ['id' => $this->pizzas->id, 'name' => 'Rosse', 'section' => 'pizzas'],
        'manual_allergens' => [['id' => $gluten, 'code' => 'gluten', 'name' => 'Glutine']],
    ]]);
});

it('updates a product and replaces its relations', function () {
    $product = Product::factory()->for($this->pizzas)->create();
    $product->ingredients()->attach(Ingredient::factory()->create());

    $this->putJson("/api/v1/admin/products/{$product->id}", productPayload(['name' => 'Marinara', 'price_cents' => 550]))
        ->assertOk()
        ->assertJsonPath('data.slug', 'marinara')
        ->assertJsonPath('data.price_cents', 550)
        ->assertJsonPath('data.ingredients', []);
});

it('rejects tomato on a white pizza', function () {
    $white = Category::factory()->create(['name' => 'Bianche', 'is_white' => true]);
    $tomato = Ingredient::factory()->create(['is_tomato' => true]);

    $this->postJson('/api/v1/admin/products', productPayload(['category_id' => $white->id, 'ingredient_ids' => [$tomato->id]]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('ingredient_ids');
});

it('allows format and abv only on beverages', function () {
    $this->postJson('/api/v1/admin/products', productPayload(['format' => '0,33 L', 'abv' => 5]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['format', 'abv']);

    $beverages = Category::factory()->create(['section' => 'beverages', 'name' => 'Birre']);

    $this->postJson('/api/v1/admin/products', productPayload(['category_id' => $beverages->id, 'name' => 'Birra', 'format' => '0,33 L', 'abv' => 5]))
        ->assertCreated()
        ->assertJsonPath('data.abv', 5)
        ->assertJsonPath('data.category.section', 'beverages');
});

it('validates required fields, limits and duplicate names', function () {
    Product::factory()->for($this->pizzas)->create(['name' => 'Margherita']);

    $this->postJson('/api/v1/admin/products', ['name' => 'Margherita', 'price_cents' => 1.5])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['category_id', 'name', 'price_cents', 'is_vegan', 'ingredient_ids', 'allergen_ids']);
});

it('deletes a product and its pivots', function () {
    $product = Product::factory()->for($this->pizzas)->create();
    $product->ingredients()->attach(Ingredient::factory()->create());
    $product->allergens()->attach(Allergen::query()->value('id'));

    $this->deleteJson("/api/v1/admin/products/{$product->id}")->assertNoContent();
    expect(Product::query()->count())->toBe(0);
});

it('returns 404 json for a missing product', function () {
    $this->getJson('/api/v1/admin/products/999')->assertNotFound()->assertJsonStructure(['message']);
});

it('lists products paginated and filtered', function () {
    $desserts = Category::factory()->create(['section' => 'desserts', 'name' => 'Dolci']);
    Product::factory()->for($this->pizzas)->count(16)->create();
    Product::factory()->for($desserts)->create(['name' => 'Tiramisù']);

    $this->getJson('/api/v1/admin/products')
        ->assertOk()
        ->assertJsonCount(15, 'data')
        ->assertJsonPath('meta.total', 17)
        ->assertJsonStructure(['data', 'links' => ['first', 'last', 'prev', 'next'], 'meta' => ['current_page', 'last_page', 'per_page', 'total']]);

    $this->getJson('/api/v1/admin/products?section=desserts')->assertJsonPath('data.*.name', ['Tiramisù']);
    $this->getJson("/api/v1/admin/products?category_id={$desserts->id}")->assertJsonCount(1, 'data');
    $this->getJson('/api/v1/admin/products?search=tiram')->assertJsonPath('data.0.slug', 'tiramisu');
    $this->getJson('/api/v1/admin/products?search=%25')->assertJsonCount(0, 'data');
    $this->getJson('/api/v1/admin/products?search=_')->assertJsonCount(0, 'data');
});
