<?php

namespace Database\Seeders;

/**
 * Demo data for a coffee shop.
 *
 * This is the template the team has been using from the start, so the numbers
 * and the badge spread stay exactly as before: 2 expired, 5 expiring soon,
 * 3 low stock, 5 OK.
 */
class CoffeeShopSeeder extends DemoTemplateSeeder
{
    protected function template(): array
    {
        return [
            'name' => 'Coffee shop',

            'categories' => [
                'Coffee' => 'Beans, ground coffee and cocoa',
                'Dairy' => 'Milk, cream, butter and cheese',
                'Bakery' => 'Bread and pastries',
                'Produce' => 'Fresh fruit and vegetables',
                'Dry Goods' => 'Long-life pantry stock',
            ],

            'suppliers' => [
                ['Highland Coffee Roasters', 'Raj Kumar', '03-7788 1204', 'sales@highlandroast.test'],
                ['Fresh Valley Dairy', 'Siti Aminah', '03-5512 8890', 'orders@freshvalley.test'],
                ['Greenfield Produce', 'Lim Wei Jie', '03-6201 4477', 'supply@greenfield.test'],
            ],

            // name, unit, quantity, low stock level, days until expiry,
            // category, supplier
            'ingredients' => [
                ['Whole Milk', 'litre', 12, 5, 4, 'Dairy', 'Fresh Valley Dairy'],
                ['Butter', 'kg', 3, 2, 20, 'Dairy', 'Fresh Valley Dairy'],
                ['Cheddar Cheese', 'kg', 1.5, 3, 30, 'Dairy', 'Fresh Valley Dairy'],
                ['Greek Yoghurt', 'litre', 3, 2, -3, 'Dairy', 'Fresh Valley Dairy'],
                ['Espresso Beans', 'kg', 8, 3, 120, 'Coffee', 'Highland Coffee Roasters'],
                ['Filter Coffee Beans', 'kg', 2, 4, 90, 'Coffee', 'Highland Coffee Roasters'],
                ['Cocoa Powder', 'kg', 1, 1, 200, 'Coffee', 'Highland Coffee Roasters'],
                ['Sourdough Loaf', 'pcs', 10, 6, 1, 'Bakery', 'Fresh Valley Dairy'],
                ['Croissant', 'pcs', 0, 4, 1, 'Bakery', 'Fresh Valley Dairy'],
                ['Bread Flour', 'kg', 25, 10, 180, 'Bakery', 'Greenfield Produce'],
                ['Tomatoes', 'kg', 4, 6, 3, 'Produce', 'Greenfield Produce'],
                ['Lettuce', 'kg', 2, 2, 2, 'Produce', 'Greenfield Produce'],
                ['Lemons', 'kg', 5, 2, 9, 'Produce', 'Greenfield Produce'],
                ['Olive Oil', 'litre', 10, 3, 365, 'Dry Goods', 'Greenfield Produce'],
                ['Canned Tomatoes', 'pcs', 6, 4, -10, 'Dry Goods', 'Greenfield Produce'],
            ],

            // ingredient, type, amount, reason, days ago, hours ago
            'records' => [
                ['Olive Oil', 'In', 10, 'delivery_received', 20, 3],
                ['Bread Flour', 'In', 25, 'delivery_received', 15, 2],
                ['Greek Yoghurt', 'In', 6, 'delivery_received', 14, 5],
                ['Whole Milk', 'In', 20, 'delivery_received', 12, 1],
                ['Espresso Beans', 'In', 10, 'delivery_received', 11, 4],
                ['Whole Milk', 'Out', 5, 'used_in_kitchen', 9, 6],
                ['Cocoa Powder', 'Out', 0.5, 'used_in_kitchen', 8, 2],
                ['Filter Coffee Beans', 'Out', 1, 'used_in_kitchen', 7, 3],
                ['Tomatoes', 'In', 8, 'delivery_received', 6, 1],
                ['Canned Tomatoes', 'Out', 4, 'wasted_or_expired', 5, 4],
                ['Espresso Beans', 'Out', 2, 'used_in_kitchen', 5, 1],
                ['Cheddar Cheese', 'Out', 1.5, 'used_in_kitchen', 4, 5],
                ['Lemons', 'In', 5, 'delivery_received', 3, 2],
                ['Greek Yoghurt', 'Out', 3, 'wasted_or_expired', 3, 1],
                ['Whole Milk', 'Out', 3, 'used_in_kitchen', 2, 7],
                ['Croissant', 'Out', 6, 'used_in_kitchen', 2, 4],
                ['Lettuce', 'Out', 1, 'wasted_or_expired', 2, 2],
                ['Sourdough Loaf', 'In', 12, 'delivery_received', 1, 6],
                ['Sourdough Loaf', 'Out', 2, 'used_in_kitchen', 1, 3],
                ['Tomatoes', 'Out', 4, 'used_in_kitchen', 1, 1],
            ],
        ];
    }
}
