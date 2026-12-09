<?php

use App\Enums\MenuSection;
use App\Models\Allergen;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AllergenSeeder;

beforeEach(function () {
    config(['app.admin.email' => 'admin@example.com', 'app.admin.password' => 'secret-password']);
    $this->seed();
});

it('seeds the EU-14 allergens', function () {
    expect(Allergen::query()->orderBy('id')->pluck('code')->all())
        ->toBe(array_keys(AllergenSeeder::ALLERGENS));
});

it('gives every pizza the gluten allergen', function () {
    $pizzas = Product::query()
        ->whereRelation('category', 'section', MenuSection::Pizzas)
        ->with(['ingredients.allergens', 'allergens'])
        ->get();

    expect($pizzas)->not->toBeEmpty();
    $pizzas->each(fn (Product $pizza) => expect($pizza->allergenList()->pluck('code'))->toContain('gluten'));
});

it('merges ingredient and manual allergens without duplicates, sorted by name', function () {
    $product = Product::query()->where('slug', 'capricciosa')->with(['ingredients.allergens', 'allergens'])->firstOrFail();
    $product->allergens()->attach(Allergen::query()->where('code', 'gluten')->value('id'));
    $product->load('allergens');

    expect($product->allergenList()->pluck('code')->all())->toBe(['gluten', 'milk', 'eggs']);
});

it('keeps tomato off white pizzas', function () {
    $whiteWithTomato = Product::query()
        ->whereRelation('category', 'is_white', true)
        ->whereRelation('ingredients', 'is_tomato', true)
        ->count();

    expect($whiteWithTomato)->toBe(0);
});

it('seeds one admin from config', function () {
    expect(User::query()->where('is_admin', true)->pluck('email')->all())->toBe(['admin@example.com']);
});

it('can be run twice without duplicating rows', function () {
    $this->seed();

    expect(Allergen::query()->count())->toBe(14)
        ->and(Product::query()->count())->toBe(22)
        ->and(User::query()->count())->toBe(1);
});
