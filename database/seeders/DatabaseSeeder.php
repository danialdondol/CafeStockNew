<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Fill the database with sample data.
     *
     * Everyone on the team runs this same seeder, so everyone sees the same
     * records and bugs are easy to reproduce. No real names or businesses.
     */
    public function run(): void
    {
        // ------------------------------------------------------------------
        // 1. Clear old data.
        //    Children first: a table must go before the table it points at.
        // ------------------------------------------------------------------
        DB::table('stock_records')->delete();
        DB::table('purchase_order_items')->delete();
        DB::table('purchase_orders')->delete();
        DB::table('ingredients')->delete();
        DB::table('suppliers')->delete();
        DB::table('categories')->delete();
        DB::table('users')->delete();

        $now = Carbon::now();

        // ------------------------------------------------------------------
        // 2. Admin user. This is the account used during the presentation.
        // ------------------------------------------------------------------
        $userId = DB::table('users')->insertGetId([
            'name' => 'Admin',
            'email' => 'admin@cafestock.test',
            'password' => Hash::make('cafestock123'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // ------------------------------------------------------------------
        // 3. Categories
        // ------------------------------------------------------------------
        $categoryIds = [];
        $categories = [
            'Dairy' => 'Milk, cream, butter and cheese',
            'Coffee' => 'Beans, ground coffee and cocoa',
            'Bakery' => 'Bread, flour and pastries',
            'Produce' => 'Fresh fruit and vegetables',
            'Dry Goods' => 'Long-life pantry stock',
        ];

        foreach ($categories as $name => $description) {
            $categoryIds[$name] = DB::table('categories')->insertGetId([
                'name' => $name,
                'description' => $description,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ------------------------------------------------------------------
        // 4. Suppliers
        // ------------------------------------------------------------------
        $suppliers = [
            ['Fresh Valley Dairy', 'Siti Aminah', '03-5512 8890', 'orders@freshvalley.test'],
            ['Highland Coffee Roasters', 'Raj Kumar', '03-7788 1204', 'sales@highlandroast.test'],
            ['Greenfield Produce', 'Lim Wei Jie', '03-6201 4477', 'supply@greenfield.test'],
        ];
        $supplierIds = [];
        foreach ($suppliers as [$name, $person, $phone, $email]) {
            $supplierIds[$name] = DB::table('suppliers')->insertGetId([
                'name' => $name,
                'contact_person' => $person,
                'phone' => $phone,
                'email' => $email,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ------------------------------------------------------------------
        // 5. Ingredients
        //
        //    Positive day offset = expires in the future.
        //    Negative day offset = already expired.
        //
        //    The data is chosen on purpose so every status badge appears:
        //      2 expired, 5 expiring soon, 3 low stock, 5 normal.
        // ------------------------------------------------------------------
        $ingredients = [
            // name,                  unit,    qty,  low,  days,  category,     supplier
            ['Whole Milk',            'litre',  12,    5,     4,  'Dairy',      'Fresh Valley Dairy'],
            ['Butter',                'kg',      3,    2,    20,  'Dairy',      'Fresh Valley Dairy'],
            ['Cheddar Cheese',        'kg',    1.5,    3,    30,  'Dairy',      'Fresh Valley Dairy'],
            ['Greek Yoghurt',         'litre',   3,    2,    -3,  'Dairy',      'Fresh Valley Dairy'],
            ['Espresso Beans',        'kg',      8,    3,   120,  'Coffee',     'Highland Coffee Roasters'],
            ['Filter Coffee Beans',   'kg',      2,    4,    90,  'Coffee',     'Highland Coffee Roasters'],
            ['Cocoa Powder',          'kg',      1,    1,   200,  'Coffee',     'Highland Coffee Roasters'],
            ['Sourdough Loaf',        'pcs',    10,    6,     1,  'Bakery',     'Fresh Valley Dairy'],
            ['Croissant',             'pcs',     0,    4,     1,  'Bakery',     'Fresh Valley Dairy'],
            ['Bread Flour',           'kg',     25,   10,   180,  'Bakery',     'Greenfield Produce'],
            ['Tomatoes',              'kg',      4,    6,     3,  'Produce',    'Greenfield Produce'],
            ['Lettuce',               'kg',      2,    2,     2,  'Produce',    'Greenfield Produce'],
            ['Lemons',                'kg',      5,    2,     9,  'Produce',    'Greenfield Produce'],
            ['Olive Oil',             'litre',  10,    3,   365,  'Dry Goods',  'Greenfield Produce'],
            ['Canned Tomatoes',       'pcs',     6,    4,   -10,  'Dry Goods',  'Greenfield Produce'],
        ];

        $ingredientIds = [];
        foreach ($ingredients as [$name, $unit, $qty, $low, $days, $category, $supplier]) {
            $ingredientIds[$name] = DB::table('ingredients')->insertGetId([
                'name' => $name,
                'unit' => $unit,
                'quantity' => $qty,
                'low_stock_level' => $low,
                'expiry_date' => $now->copy()->addDays($days)->toDateString(),
                'category_id' => $categoryIds[$category],
                'supplier_id' => $supplierIds[$supplier],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ------------------------------------------------------------------
        // 6. Stock records.
        //
        //    An 'In' record always uses delivery_received. An 'Out' record
        //    uses used_in_kitchen or wasted_or_expired — the same rule the
        //    stock form will enforce later.
        //
        //    These are a sample of recent history, not the complete ledger.
        // ------------------------------------------------------------------
        $records = [
            // ingredient,              type,   amount, reason,                 days ago, hours ago
            ['Olive Oil',              'In',     10,   'delivery_received',    20, 3],
            ['Bread Flour',            'In',     25,   'delivery_received',    15, 2],
            ['Greek Yoghurt',          'In',      6,   'delivery_received',    14, 5],
            ['Whole Milk',             'In',     20,   'delivery_received',    12, 1],
            ['Espresso Beans',         'In',     10,   'delivery_received',    11, 4],
            ['Whole Milk',             'Out',     5,   'used_in_kitchen',       9, 6],
            ['Cocoa Powder',           'Out',   0.5,   'used_in_kitchen',       8, 2],
            ['Filter Coffee Beans',    'Out',     1,   'used_in_kitchen',       7, 3],
            ['Tomatoes',               'In',      8,   'delivery_received',     6, 1],
            ['Canned Tomatoes',        'Out',     4,   'wasted_or_expired',     5, 4],
            ['Espresso Beans',         'Out',     2,   'used_in_kitchen',       5, 1],
            ['Cheddar Cheese',         'Out',   1.5,   'used_in_kitchen',       4, 5],
            ['Lemons',                 'In',      5,   'delivery_received',     3, 2],
            ['Greek Yoghurt',          'Out',     3,   'wasted_or_expired',     3, 1],
            ['Whole Milk',             'Out',     3,   'used_in_kitchen',       2, 7],
            ['Croissant',              'Out',     6,   'used_in_kitchen',       2, 4],
            ['Lettuce',                'Out',     1,   'wasted_or_expired',     2, 2],
            ['Sourdough Loaf',         'In',     12,   'delivery_received',     1, 6],
            ['Sourdough Loaf',         'Out',     2,   'used_in_kitchen',       1, 3],
            ['Tomatoes',               'Out',     4,   'used_in_kitchen',       1, 1],
        ];

        $rows = [];
        foreach ($records as [$ingredient, $type, $amount, $reason, $days, $hours]) {
            $at = $now->copy()->subDays($days)->subHours($hours);
            $rows[] = [
                'ingredient_id' => $ingredientIds[$ingredient],
                'user_id' => $userId,
                'type' => $type,
                'amount' => $amount,
                'reason' => $reason,
                'recorded_at' => $at,
                'created_at' => $at,
                'updated_at' => $at,
            ];
        }
        DB::table('stock_records')->insert($rows);

        // ------------------------------------------------------------------
        // 7. Report what was created.
        // ------------------------------------------------------------------
        $this->command->info('Seeded '.count($categoryIds).' categories, '
            .count($supplierIds).' suppliers, '
            .count($ingredientIds).' ingredients, '
            .count($rows).' stock records.');
        $this->command->info('Admin login: admin@cafestock.test / cafestock123');
    }
}
