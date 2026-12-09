<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AllergenSeeder::class,
            IngredientSeeder::class,
            MenuSeeder::class,
        ]);

        $email = config('app.admin.email');
        $password = config('app.admin.password');

        if (! is_string($email) || ! is_string($password) || $email === '' || $password === '') {
            $this->command->warn('ADMIN_EMAIL or ADMIN_PASSWORD not set: admin user not seeded.');

            return;
        }

        $admin = User::query()->firstOrNew(['email' => $email]);
        $admin->fill(['name' => 'Admin', 'password' => $password]);
        $admin->is_admin = true;
        $admin->save();
    }
}
