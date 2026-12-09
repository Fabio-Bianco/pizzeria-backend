<?php

namespace Database\Seeders;

use App\Enums\MenuSection;
use App\Models\Allergen;
use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class MenuSeeder extends Seeder
{
    private const MENU = [
        [
            'section' => MenuSection::Pizzas,
            'name' => 'Classiche',
            'is_white' => false,
            'products' => [
                ['name' => 'Margherita', 'price_cents' => 650, 'description' => 'Pomodoro San Marzano DOP, mozzarella fior di latte, basilico fresco, olio EVO.', 'ingredients' => ['Impasto', 'Pomodoro', 'Mozzarella', 'Basilico']],
                ['name' => 'Marinara', 'price_cents' => 550, 'description' => 'Pomodoro, aglio, origano, olio EVO.', 'is_vegan' => true, 'ingredients' => ['Impasto', 'Pomodoro', 'Aglio', 'Origano']],
                ['name' => 'Diavola', 'price_cents' => 800, 'description' => 'Pomodoro, mozzarella, salame piccante.', 'ingredients' => ['Impasto', 'Pomodoro', 'Mozzarella', 'Salame piccante']],
                ['name' => 'Capricciosa', 'price_cents' => 900, 'description' => 'Pomodoro, mozzarella, prosciutto cotto, funghi, olive, carciofi, uovo.', 'ingredients' => ['Impasto', 'Pomodoro', 'Mozzarella', 'Prosciutto cotto', 'Funghi', 'Olive nere', 'Carciofi', 'Uova']],
                ['name' => 'Quattro Stagioni', 'price_cents' => 950, 'description' => 'Pomodoro, mozzarella, prosciutto cotto, funghi, olive, carciofi.', 'ingredients' => ['Impasto', 'Pomodoro', 'Mozzarella', 'Prosciutto cotto', 'Funghi', 'Olive nere', 'Carciofi']],
                ['name' => 'Tonno e Cipolla', 'price_cents' => 850, 'description' => 'Pomodoro, mozzarella, tonno, cipolla rossa.', 'ingredients' => ['Impasto', 'Pomodoro', 'Mozzarella', 'Tonno', 'Cipolla rossa']],
            ],
        ],
        [
            'section' => MenuSection::Pizzas,
            'name' => 'Bianche',
            'is_white' => true,
            'products' => [
                ['name' => 'Quattro Formaggi', 'price_cents' => 850, 'description' => 'Mozzarella, gorgonzola, parmigiano.', 'ingredients' => ['Impasto', 'Mozzarella', 'Gorgonzola', 'Parmigiano']],
                ['name' => 'Rucola e Grana', 'price_cents' => 900, 'description' => 'Mozzarella, rucola fresca, scaglie di parmigiano, olio EVO.', 'ingredients' => ['Impasto', 'Mozzarella', 'Rucola', 'Parmigiano']],
            ],
        ],
        [
            'section' => MenuSection::Pizzas,
            'name' => 'Speciali',
            'is_white' => false,
            'products' => [
                ['name' => 'Bufalina', 'price_cents' => 1000, 'description' => 'Pomodoro, mozzarella di bufala DOP, basilico, olio EVO.', 'ingredients' => ['Impasto', 'Pomodoro', 'Mozzarella di bufala', 'Basilico']],
                ['name' => 'Vegetariana', 'price_cents' => 900, 'description' => 'Pomodoro, mozzarella, verdure grigliate di stagione.', 'ingredients' => ['Impasto', 'Pomodoro', 'Mozzarella', 'Verdure grigliate']],
            ],
        ],
        [
            'section' => MenuSection::Appetizers,
            'name' => 'Antipasti',
            'is_white' => false,
            'products' => [
                ['name' => 'Bruschette', 'price_cents' => 450, 'description' => 'Pane tostato, pomodoro, basilico, aglio.', 'is_vegan' => true, 'ingredients' => ['Pane', 'Pomodoro', 'Basilico', 'Aglio']],
                ['name' => "Olive all'Ascolana", 'price_cents' => 550, 'description' => 'Olive verdi ripiene di carne, impanate e fritte.', 'ingredients' => ['Olive verdi', 'Carne', 'Uova', 'Pangrattato']],
                ['name' => 'Fritto misto', 'price_cents' => 650, 'description' => 'Supplì, crocchette di patate, mozzarelline.', 'ingredients' => ['Pangrattato', 'Mozzarella', 'Uova', 'Patate']],
                ['name' => 'Antipasto misto', 'price_cents' => 800, 'description' => 'Prosciutto crudo, salame, formaggi misti.', 'ingredients' => ['Prosciutto crudo', 'Salame dolce', 'Mozzarella', 'Parmigiano']],
                ['name' => 'Caprese', 'price_cents' => 500, 'description' => 'Mozzarella di bufala, pomodoro e basilico.', 'ingredients' => ['Mozzarella di bufala', 'Pomodoro', 'Basilico']],
            ],
        ],
        [
            'section' => MenuSection::Desserts,
            'name' => 'Dolci',
            'is_white' => false,
            'products' => [
                ['name' => 'Tiramisù', 'price_cents' => 550, 'description' => 'Savoiardi, caffè, crema al mascarpone, cacao.', 'ingredients' => ['Savoiardi', 'Caffè', 'Mascarpone', 'Uova', 'Zucchero', 'Cacao']],
                ['name' => 'Panna cotta', 'price_cents' => 450, 'description' => 'Panna cotta alla vaniglia.', 'ingredients' => ['Panna', 'Zucchero']],
                ['name' => 'Torta al cioccolato', 'price_cents' => 500, 'description' => 'Torta morbida al cacao.', 'ingredients' => ['Farina', 'Uova', 'Burro', 'Cacao', 'Zucchero']],
            ],
        ],
        [
            'section' => MenuSection::Beverages,
            'name' => 'Bevande',
            'is_white' => false,
            'products' => [
                ['name' => 'Acqua naturale', 'price_cents' => 100, 'format' => '0,5 L', 'is_vegan' => true],
                ['name' => 'Acqua frizzante', 'price_cents' => 100, 'format' => '0,5 L', 'is_vegan' => true],
                ['name' => 'Coca-Cola', 'price_cents' => 250, 'format' => '0,33 L', 'is_vegan' => true],
                ['name' => 'Birra chiara', 'price_cents' => 350, 'format' => '0,33 L', 'abv' => 4.8, 'allergens' => ['gluten']],
            ],
        ],
    ];

    public function run(): void
    {
        $ingredientIds = Ingredient::query()->pluck('id', 'name');
        $allergenIds = Allergen::query()->pluck('id', 'code');

        foreach (self::MENU as $position => $categoryData) {
            $category = Category::query()->updateOrCreate(
                ['section' => $categoryData['section'], 'name' => $categoryData['name']],
                ['is_white' => $categoryData['is_white'], 'position' => $position],
            );

            foreach ($categoryData['products'] as $productData) {
                $product = $category->products()->updateOrCreate(
                    ['name' => $productData['name']],
                    Arr::except($productData, ['name', 'ingredients', 'allergens']),
                );
                $product->ingredients()->sync(SeedReference::ids($ingredientIds, $productData['ingredients'] ?? []));
                $product->allergens()->sync(SeedReference::ids($allergenIds, $productData['allergens'] ?? []));
            }
        }
    }
}
