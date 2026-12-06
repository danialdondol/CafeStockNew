<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * The default demo data.
     *
     * The project ships with three business templates so the same app can be
     * shown as a coffee shop, a dessert cafe or a restaurant. This default is
     * the coffee shop, which is what the team has been using all along.
     *
     * Switch template by seeding one of the others directly:
     *
     *   php artisan db:seed --class=DessertCafeSeeder
     *   php artisan db:seed --class=RestaurantSeeder
     *   php artisan db:seed --class=CoffeeShopSeeder
     *
     * Each one clears the business tables and reloads from scratch, so the
     * demo account and the password stay the same.
     */
    public function run(): void
    {
        $this->call(CoffeeShopSeeder::class);
    }
}
