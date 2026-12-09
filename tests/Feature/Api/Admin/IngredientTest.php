<?php

use App\Models\Allergen;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use Database\Seeders\AllergenSeeder;

beforeEach(function () {
    $this->seed(AllergenSeeder::class);
    $this->actingAs(admin());
});

it('creates an ingredient with allergens and replaces them on update', function () {
    $milk = Allergen::query()->where('code', 'milk')->value('id');
    $eggs = Allergen::query()->where('code', 'eggs')->value('id');

    $id = $this->postJson('/api/v1/admin/ingredients', ['name' => 'Ricotta', 'is_tomato' => false, 'allergen_ids' => [$milk]])
        ->assertCreated()
        ->assertJsonPath('data.slug', 'ricotta')
        ->assertJsonPath('data.allergens', [['id' => $milk, 'code' => 'milk', 'name' => 'Latte']])
        ->json('data.id');

    $this->putJson("/api/v1/admin/ingredients/{$id}", ['name' => 'Ricotta', 'is_tomato' => false, 'allergen_ids' => [$eggs]])
        ->assertOk()
        ->assertJsonPath('data.allergens.*.code', ['eggs']);

    $this->getJson('/api/v1/admin/ingredients')->assertOk()->assertJsonCount(1, 'data');
});

it('returns 422 for unknown allergens and duplicate slugs', function () {
    Ingredient::factory()->create(['name' => 'Caffè']);

    $this->postJson('/api/v1/admin/ingredients', ['name' => 'Caffe', 'is_tomato' => false, 'allergen_ids' => [999]])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'allergen_ids.0']);
});

it('deletes an unused ingredient and its allergen links', function () {
    $ingredient = Ingredient::factory()->create();
    $ingredient->allergens()->attach(Allergen::query()->value('id'));

    $this->deleteJson("/api/v1/admin/ingredients/{$ingredient->id}")->assertNoContent();
    expect(Ingredient::query()->count())->toBe(0);
});

it('returns 409 when deleting an ingredient in use and keeps its allergens', function () {
    $ingredient = Ingredient::factory()->create();
    $ingredient->allergens()->attach(Allergen::query()->value('id'));
    Product::factory()->create()->ingredients()->attach($ingredient);

    $this->deleteJson("/api/v1/admin/ingredients/{$ingredient->id}")->assertConflict();
    expect($ingredient->allergens()->count())->toBe(1);
});

it('refuses to flag as tomato an ingredient used on a white pizza', function () {
    $ingredient = Ingredient::factory()->create();
    Product::factory()->for(Category::factory()->state(['is_white' => true]))->create()->ingredients()->attach($ingredient);

    $this->putJson("/api/v1/admin/ingredients/{$ingredient->id}", ['name' => $ingredient->name, 'is_tomato' => true, 'allergen_ids' => []])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('is_tomato');
});

it('lists allergens ordered by name', function () {
    $this->getJson('/api/v1/admin/allergens')
        ->assertOk()
        ->assertJsonCount(14, 'data')
        ->assertJsonPath('data.0.name', 'Anidride solforosa e solfiti');
});
