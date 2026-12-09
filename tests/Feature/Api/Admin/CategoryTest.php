<?php

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;

beforeEach(fn () => $this->actingAs(admin()));

it('creates, shows, updates and deletes a category', function () {
    $id = $this->postJson('/api/v1/admin/categories', ['section' => 'pizzas', 'name' => 'Rosse', 'is_white' => false, 'position' => 3])
        ->assertCreated()
        ->assertExactJson(['data' => ['id' => Category::query()->value('id'), 'section' => 'pizzas', 'name' => 'Rosse', 'slug' => 'rosse', 'is_white' => false, 'position' => 3]])
        ->json('data.id');

    $this->getJson("/api/v1/admin/categories/{$id}")->assertOk()->assertJsonPath('data.name', 'Rosse');

    $this->putJson("/api/v1/admin/categories/{$id}", ['section' => 'pizzas', 'name' => 'Rosse classiche', 'is_white' => true, 'position' => 1])
        ->assertOk()
        ->assertJsonPath('data.slug', 'rosse-classiche')
        ->assertJsonPath('data.is_white', true);

    $this->deleteJson("/api/v1/admin/categories/{$id}")->assertNoContent();
    expect(Category::query()->count())->toBe(0);
});

it('returns 422 for invalid input and duplicate names', function () {
    Category::factory()->create(['name' => 'Rosse']);

    $this->postJson('/api/v1/admin/categories', ['section' => 'drinks', 'name' => 'Rosse', 'is_white' => 'x', 'position' => -1])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['section', 'name', 'is_white', 'position']);
});

it('returns 409 when deleting a category in use', function () {
    $product = Product::factory()->create();

    $this->deleteJson("/api/v1/admin/categories/{$product->category_id}")
        ->assertConflict()
        ->assertJson(['message' => 'The resource is in use and cannot be deleted.']);
});

it('refuses to make a category white when its products contain tomato', function () {
    $product = Product::factory()->create();
    $product->ingredients()->attach(Ingredient::factory()->create(['is_tomato' => true]));

    $this->putJson("/api/v1/admin/categories/{$product->category_id}", ['section' => 'pizzas', 'name' => 'Rosse', 'is_white' => true, 'position' => 0])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('is_white');
});

it('refuses to move a category with beverage fields out of beverages', function () {
    $category = Category::factory()->create(['section' => 'beverages']);
    Product::factory()->for($category)->create(['format' => '0,33 L']);

    $this->putJson("/api/v1/admin/categories/{$category->id}", ['section' => 'desserts', 'name' => $category->name, 'is_white' => false, 'position' => 0])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('section');
});
