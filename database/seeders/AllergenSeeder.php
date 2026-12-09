<?php

namespace Database\Seeders;

use App\Models\Allergen;
use Illuminate\Database\Seeder;

class AllergenSeeder extends Seeder
{
    public const ALLERGENS = [
        'gluten' => 'Glutine',
        'crustaceans' => 'Crostacei',
        'eggs' => 'Uova',
        'fish' => 'Pesce',
        'peanuts' => 'Arachidi',
        'soy' => 'Soia',
        'milk' => 'Latte',
        'nuts' => 'Frutta a guscio',
        'celery' => 'Sedano',
        'mustard' => 'Senape',
        'sesame' => 'Sesamo',
        'sulphites' => 'Anidride solforosa e solfiti',
        'lupin' => 'Lupini',
        'molluscs' => 'Molluschi',
    ];

    public function run(): void
    {
        foreach (self::ALLERGENS as $code => $name) {
            Allergen::query()->updateOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
