<?php

namespace Database\Seeders;

/**
 * Demo data for a dessert cafe.
 *
 * Same shape as the coffee shop template, different business: pastries,
 * chocolate, cream and fruit. The badge spread is kept at 2 expired,
 * 5 expiring soon, 3 low stock, 5 OK so the dashboard looks the same
 * whichever template is loaded.
 */
class DessertCafeSeeder extends DemoTemplateSeeder
{
    protected function template(): array
    {
        return [
            'name' => 'Dessert cafe',

            'categories' => [
                'Cake & Pastry' => 'Flour, eggs and baking staples',
                'Chocolate & Nuts' => 'Couverture, cocoa and nut flours',
                'Fruit' => 'Fresh berries and citrus',
                'Dairy' => 'Cream, mascarpone and butter',
                'Dry Goods' => 'Sugar, gelatine and long-life stock',
            ],

            'suppliers' => [
                ['Sweet Supply Co.', 'Nurul Huda', '03-5566 2100', 'orders@sweetsupply.test'],
                ['Cocoa & Co.', 'Daniel Tan', '03-8899 3311', 'sales@cocoaandco.test'],
                ['Orchard Fresh', 'Ahmad Zaki', '03-4477 6622', 'supply@orchardfresh.test'],
            ],

            // name, unit, quantity, low stock level, days until expiry,
            // category, supplier
            'ingredients' => [
                ['Dark Chocolate 70%', 'kg', 6, 2, 120, 'Chocolate & Nuts', 'Cocoa & Co.'],
                ['White Chocolate', 'kg', 1.2, 2, 60, 'Chocolate & Nuts', 'Cocoa & Co.'],
                ['Cocoa Powder', 'kg', 0.8, 1, 200, 'Chocolate & Nuts', 'Cocoa & Co.'],
                ['Almond Flour', 'kg', 8, 4, 150, 'Cake & Pastry', 'Sweet Supply Co.'],
                ['Caster Sugar', 'kg', 20, 5, 300, 'Dry Goods', 'Sweet Supply Co.'],
                ['Icing Sugar', 'kg', 10, 4, 7, 'Dry Goods', 'Sweet Supply Co.'],
                ['Vanilla Extract', 'litre', 0.5, 1, 240, 'Dry Goods', 'Sweet Supply Co.'],
                ['Gelatine Sheets', 'pack', 3, 2, -20, 'Dry Goods', 'Sweet Supply Co.'],
                ['Fresh Cream', 'litre', 9, 4, 5, 'Dairy', 'Sweet Supply Co.'],
                ['Mascarpone', 'kg', 3, 2, 2, 'Dairy', 'Sweet Supply Co.'],
                ['Butter', 'kg', 4, 2, 25, 'Dairy', 'Sweet Supply Co.'],
                ['Eggs', 'pcs', 24, 12, 18, 'Cake & Pastry', 'Sweet Supply Co.'],
                ['Strawberries', 'kg', 5, 3, -2, 'Fruit', 'Orchard Fresh'],
                ['Blueberries', 'kg', 2, 2, 6, 'Fruit', 'Orchard Fresh'],
                ['Lemon', 'kg', 3, 2, 7, 'Fruit', 'Orchard Fresh'],
            ],

            // ingredient, type, amount, reason, days ago, hours ago
            'records' => [
                ['Dark Chocolate 70%', 'In', 10, 'delivery_received', 12, 3],
                ['Almond Flour', 'In', 5, 'delivery_received', 10, 2],
                ['Caster Sugar', 'In', 25, 'delivery_received', 14, 1],
                ['Icing Sugar', 'In', 10, 'delivery_received', 9, 4],
                ['Strawberries', 'In', 6, 'delivery_received', 4, 2],
                ['Fresh Cream', 'In', 12, 'delivery_received', 3, 5],
                ['Eggs', 'In', 30, 'delivery_received', 5, 1],
                ['Mascarpone', 'In', 4, 'delivery_received', 6, 3],
                ['Gelatine Sheets', 'Out', 2, 'wasted_or_expired', 8, 2],
                ['Strawberries', 'Out', 1, 'wasted_or_expired', 1, 4],
                ['Fresh Cream', 'Out', 3, 'used_in_kitchen', 1, 6],
                ['Butter', 'Out', 2, 'used_in_kitchen', 2, 3],
                ['Blueberries', 'Out', 1, 'used_in_kitchen', 2, 1],
                ['Lemon', 'Out', 1, 'used_in_kitchen', 3, 5],
            ],
        ];
    }
}
