<?php

namespace Database\Seeders;

/**
 * Demo data for a restaurant kitchen.
 *
 * Meat, seafood, vegetables and pantry stock. Same shape as the other two
 * templates, same badge spread: 2 expired, 5 expiring soon, 3 low stock,
 * 5 OK.
 */
class RestaurantSeeder extends DemoTemplateSeeder
{
    protected function template(): array
    {
        return [
            'name' => 'Restaurant',

            'categories' => [
                'Meat & Poultry' => 'Chicken, beef and lamb',
                'Seafood' => 'Fresh fish and shellfish',
                'Vegetables' => 'Fresh produce for the kitchen',
                'Dry Goods' => 'Pasta, stock and long-life staples',
                'Sauces & Oils' => 'Cooking oils, purees and seasonings',
            ],

            'suppliers' => [
                ['Prime Cuts Butchery', 'Faizal Rahman', '03-7711 5500', 'orders@primecuts.test'],
                ['Ocean Catch Seafood', 'Tan Mei Ling', '03-6622 8833', 'sales@oceancatch.test'],
                ['Harvest Vegetables', 'Kumar Selvam', '03-3344 9900', 'supply@harvestveg.test'],
            ],

            // name, unit, quantity, low stock level, days until expiry,
            // category, supplier
            'ingredients' => [
                ['Chicken Breast', 'kg', 15, 5, 3, 'Meat & Poultry', 'Prime Cuts Butchery'],
                ['Beef Mince', 'kg', 8, 4, 2, 'Meat & Poultry', 'Prime Cuts Butchery'],
                ['Lamb Shank', 'kg', 2, 3, 10, 'Meat & Poultry', 'Prime Cuts Butchery'],
                ['Salmon Fillet', 'kg', 4, 2, -1, 'Seafood', 'Ocean Catch Seafood'],
                ['Prawns', 'kg', 1.5, 2, 4, 'Seafood', 'Ocean Catch Seafood'],
                ['Sea Bass', 'kg', 3, 2, 6, 'Seafood', 'Ocean Catch Seafood'],
                ['Onions', 'kg', 20, 5, 30, 'Vegetables', 'Harvest Vegetables'],
                ['Tomatoes', 'kg', 6, 4, 5, 'Vegetables', 'Harvest Vegetables'],
                ['Potatoes', 'kg', 25, 8, 45, 'Vegetables', 'Harvest Vegetables'],
                ['Garlic', 'kg', 1, 2, 60, 'Vegetables', 'Harvest Vegetables'],
                ['Olive Oil', 'litre', 12, 4, 365, 'Sauces & Oils', 'Harvest Vegetables'],
                ['Tomato Puree', 'pcs', 8, 3, 180, 'Sauces & Oils', 'Harvest Vegetables'],
                ['Black Pepper', 'kg', 0.5, 1, 240, 'Sauces & Oils', 'Harvest Vegetables'],
                ['Spaghetti', 'kg', 10, 4, 200, 'Dry Goods', 'Harvest Vegetables'],
                ['Chicken Stock', 'litre', 5, 3, -6, 'Dry Goods', 'Prime Cuts Butchery'],
            ],

            // ingredient, type, amount, reason, days ago, hours ago
            'records' => [
                ['Onions', 'In', 25, 'delivery_received', 12, 3],
                ['Potatoes', 'In', 30, 'delivery_received', 10, 2],
                ['Olive Oil', 'In', 15, 'delivery_received', 20, 4],
                ['Spaghetti', 'In', 12, 'delivery_received', 15, 1],
                ['Chicken Breast', 'In', 20, 'delivery_received', 5, 2],
                ['Beef Mince', 'In', 10, 'delivery_received', 4, 5],
                ['Salmon Fillet', 'In', 6, 'delivery_received', 3, 3],
                ['Tomatoes', 'In', 8, 'delivery_received', 2, 1],
                ['Sea Bass', 'In', 3, 'delivery_received', 1, 6],
                ['Salmon Fillet', 'Out', 2, 'used_in_kitchen', 1, 4],
                ['Prawns', 'Out', 1, 'used_in_kitchen', 1, 2],
                ['Chicken Stock', 'Out', 3, 'wasted_or_expired', 6, 5],
                ['Garlic', 'Out', 0.5, 'used_in_kitchen', 2, 3],
                ['Tomato Puree', 'Out', 2, 'used_in_kitchen', 3, 1],
            ],
        ];
    }
}
