<?php

namespace Database\Seeders;

use App\Models\Allergen;
use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public const TOMATO = 'Pomodoro';

    public const INGREDIENTS = [
        'Impasto' => ['gluten'],
        'Pane' => ['gluten'],
        'Pangrattato' => ['gluten'],
        'Farina' => ['gluten'],
        'Savoiardi' => ['gluten', 'eggs'],
        self::TOMATO => [],
        'Mozzarella' => ['milk'],
        'Mozzarella di bufala' => ['milk'],
        'Gorgonzola' => ['milk'],
        'Parmigiano' => ['milk'],
        'Mascarpone' => ['milk'],
        'Panna' => ['milk'],
        'Burro' => ['milk'],
        'Uova' => ['eggs'],
        'Tonno' => ['fish'],
        'Basilico' => [],
        'Aglio' => [],
        'Origano' => [],
        'Rucola' => [],
        'Cipolla rossa' => [],
        'Funghi' => [],
        'Carciofi' => [],
        'Olive nere' => [],
        'Olive verdi' => [],
        'Verdure grigliate' => [],
        'Patate' => [],
        'Prosciutto cotto' => [],
        'Prosciutto crudo' => [],
        'Salame piccante' => [],
        'Salame dolce' => [],
        'Carne' => [],
        'Caffè' => [],
        'Cacao' => [],
        'Zucchero' => [],
    ];

    public function run(): void
    {
        $allergenIds = Allergen::query()->pluck('id', 'code');

        foreach (self::INGREDIENTS as $name => $codes) {
            $ingredient = Ingredient::query()->updateOrCreate(['name' => $name], ['is_tomato' => $name === self::TOMATO]);
            $ingredient->allergens()->sync(SeedReference::ids($allergenIds, $codes));
        }
    }
}
