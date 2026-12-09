<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('section');
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_white')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->unique('slug', 'categories_slug_unique');
            $table->unique(['section', 'name'], 'categories_section_name_unique');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('notes')->nullable();
            $table->unsignedInteger('price_cents');
            $table->string('image_path')->nullable();
            $table->boolean('is_vegan')->default(false);
            $table->string('format')->nullable();
            $table->decimal('abv', 4, 1)->nullable();
            $table->timestamps();

            $table->foreign('category_id', 'products_category_id_foreign')
                ->references('id')->on('categories')->restrictOnDelete();
            $table->unique('slug', 'products_slug_unique');
            $table->unique(['category_id', 'name'], 'products_category_id_name_unique');
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_tomato')->default(false);
            $table->timestamps();

            $table->unique('name', 'ingredients_name_unique');
            $table->unique('slug', 'ingredients_slug_unique');
        });

        Schema::create('allergens', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->timestamps();

            $table->unique('code', 'allergens_code_unique');
        });

        Schema::create('allergen_ingredient', function (Blueprint $table) {
            $table->unsignedBigInteger('allergen_id');
            $table->unsignedBigInteger('ingredient_id');

            $table->primary(['allergen_id', 'ingredient_id'], 'allergen_ingredient_primary');
            $table->foreign('allergen_id', 'allergen_ingredient_allergen_id_foreign')
                ->references('id')->on('allergens')->restrictOnDelete();
            $table->foreign('ingredient_id', 'allergen_ingredient_ingredient_id_foreign')
                ->references('id')->on('ingredients')->restrictOnDelete();
        });

        Schema::create('ingredient_product', function (Blueprint $table) {
            $table->unsignedBigInteger('ingredient_id');
            $table->unsignedBigInteger('product_id');

            $table->primary(['ingredient_id', 'product_id'], 'ingredient_product_primary');
            $table->foreign('ingredient_id', 'ingredient_product_ingredient_id_foreign')
                ->references('id')->on('ingredients')->restrictOnDelete();
            $table->foreign('product_id', 'ingredient_product_product_id_foreign')
                ->references('id')->on('products')->restrictOnDelete();
        });

        Schema::create('allergen_product', function (Blueprint $table) {
            $table->unsignedBigInteger('allergen_id');
            $table->unsignedBigInteger('product_id');

            $table->primary(['allergen_id', 'product_id'], 'allergen_product_primary');
            $table->foreign('allergen_id', 'allergen_product_allergen_id_foreign')
                ->references('id')->on('allergens')->restrictOnDelete();
            $table->foreign('product_id', 'allergen_product_product_id_foreign')
                ->references('id')->on('products')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allergen_product');
        Schema::dropIfExists('ingredient_product');
        Schema::dropIfExists('allergen_ingredient');
        Schema::dropIfExists('allergens');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
