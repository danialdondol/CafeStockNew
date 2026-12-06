<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Shared engine for the three business templates.
 *
 * A template seeder only describes a business inside template(). This class
 * wipes the demo data and loads whatever the template describes, so all three
 * templates behave the same way and cannot drift apart.
 *
 * Each template returns:
 *
 *   [
 *       'name'        => 'Coffee shop',
 *       'categories'  => ['Coffee' => 'Beans, ground coffee and cocoa', ...],
 *       'suppliers'   => [['name', 'contact_person', 'phone', 'email'], ...],
 *       'ingredients' => [
 *           ['name', 'unit', quantity, low_stock_level, days_until_expiry, 'category', 'supplier'],
 *       ],
 *       'records'     => [
 *           ['ingredient', 'In' or 'Out', amount, 'reason', days_ago, hours_ago],
 *       ],
 *   ]
 *
 * days_until_expiry may be negative, which means the item has already expired.
 * An 'In' record must use delivery_received; an 'Out' record must use
 * used_in_kitchen or wasted_or_expired. Both rules are enforced below.
 */
abstract class DemoTemplateSeeder extends Seeder
{
    /**
     * Describe the business this seeder loads.
     */
    abstract protected function template(): array;

    public function run(): void
    {
        $template = $this->template();
        $now = Carbon::now();

        DB::transaction(function () use ($template, $now) {
            $this->clearDemoData();

            $userId = $this->createDemoUser($now);
            $categoryIds = $this->createCategories($template['categories'], $now);
            $supplierIds = $this->createSuppliers($template['suppliers'], $now);
            $ingredientIds = $this->createIngredients(
                $template['ingredients'],
                $categoryIds,
                $supplierIds,
                $now
            );
            $recordCount = $this->createStockRecords(
                $template['records'],
                $ingredientIds,
                $userId,
                $now
            );

            $this->report(
                $template,
                $categoryIds,
                $supplierIds,
                $ingredientIds,
                $recordCount,
                $now
            );
        });
    }

    /**
     * Empty the business tables, children first.
     *
     * A table must go before the table it points at, otherwise the foreign
     * keys refuse the delete.
     */
    private function clearDemoData(): void
    {
        DB::table('stock_records')->delete();
        DB::table('ingredients')->delete();
        DB::table('suppliers')->delete();
        DB::table('categories')->delete();
        DB::table('users')->delete();
    }

    /**
     * Recreate the account used during the presentation.
     */
    private function createDemoUser(Carbon $now): int
    {
        return DB::table('users')->insertGetId([
            'name' => 'Demo Admin',
            'email' => 'demo@cafestock.test',
            'password' => Hash::make('cafestock123'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * @param  array<string, string|null>  $categories  name => description
     * @return array<string, int>  name => id
     */
    private function createCategories(array $categories, Carbon $now): array
    {
        $ids = [];

        foreach ($categories as $name => $description) {
            $ids[$name] = DB::table('categories')->insertGetId([
                'name' => $name,
                'description' => $description,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return $ids;
    }

    /**
     * @param  array<int, array{0:string,1:?string,2:?string,3:?string}>  $suppliers
     * @return array<string, int>  name => id
     */
    private function createSuppliers(array $suppliers, Carbon $now): array
    {
        $ids = [];

        foreach ($suppliers as [$name, $contactPerson, $phone, $email]) {
            $ids[$name] = DB::table('suppliers')->insertGetId([
                'name' => $name,
                'contact_person' => $contactPerson,
                'phone' => $phone,
                'email' => $email,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return $ids;
    }

    /**
     * @param  array<int, array{0:string,1:string,2:int|float,3:int|float,4:int,5:string,6:string}>  $ingredients
     * @param  array<string, int>  $categoryIds
     * @param  array<string, int>  $supplierIds
     * @return array<string, int>  name => id
     */
    private function createIngredients(
        array $ingredients,
        array $categoryIds,
        array $supplierIds,
        Carbon $now
    ): array {
        $ids = [];

        foreach ($ingredients as [$name, $unit, $quantity, $lowStock, $days, $category, $supplier]) {
            // Catch typos in the template here, with a message that names the
            // offending row, instead of failing later with a foreign key error.
            if (! isset($categoryIds[$category])) {
                throw new RuntimeException(
                    "Template error: ingredient \"{$name}\" uses unknown category \"{$category}\"."
                );
            }

            if (! isset($supplierIds[$supplier])) {
                throw new RuntimeException(
                    "Template error: ingredient \"{$name}\" uses unknown supplier \"{$supplier}\"."
                );
            }

            $ids[$name] = DB::table('ingredients')->insertGetId([
                'name' => $name,
                'unit' => $unit,
                'quantity' => $quantity,
                'low_stock_level' => $lowStock,
                'expiry_date' => $now->copy()->addDays($days)->toDateString(),
                'category_id' => $categoryIds[$category],
                'supplier_id' => $supplierIds[$supplier],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return $ids;
    }

    /**
     * @param  array<int, array{0:string,1:string,2:int|float,3:string,4:int,5:int}>  $records
     * @param  array<string, int>  $ingredientIds
     * @return int  number of records written
     */
    private function createStockRecords(
        array $records,
        array $ingredientIds,
        int $userId,
        Carbon $now
    ): int {
        // Mirrors the rule the stock form will enforce: the type and the
        // reason have to agree, or the history makes no sense.
        $typeForReason = [
            'delivery_received' => 'In',
            'used_in_kitchen' => 'Out',
            'wasted_or_expired' => 'Out',
        ];

        $rows = [];

        foreach ($records as [$ingredient, $type, $amount, $reason, $daysAgo, $hoursAgo]) {
            if (! isset($ingredientIds[$ingredient])) {
                throw new RuntimeException(
                    "Template error: stock record uses unknown ingredient \"{$ingredient}\"."
                );
            }

            if (($typeForReason[$reason] ?? null) !== $type) {
                throw new RuntimeException(
                    "Template error: record for \"{$ingredient}\" has reason \"{$reason}\" "
                    . "but type \"{$type}\"."
                );
            }

            $at = $now->copy()->subDays($daysAgo)->subHours($hoursAgo);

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

        return count($rows);
    }

    /**
     * Print what was loaded, including the status badge spread.
     *
     * The three checks below are a copy of the rule on the Ingredient model.
     * They live here only so the seeder can prove the data it just wrote gives
     * the spread it was designed for.
     */
    private function report(
        array $template,
        array $categoryIds,
        array $supplierIds,
        array $ingredientIds,
        int $recordCount,
        Carbon $now
    ): void {
        $today = $now->copy()->startOfDay();
        $soon = $now->copy()->addDays(7)->startOfDay();

        $badges = ['Expired' => 0, 'Expiring soon' => 0, 'Low stock' => 0, 'OK' => 0];

        foreach ($template['ingredients'] as $row) {
            $expiry = $now->copy()->addDays($row[4])->startOfDay();
            $quantity = $row[2];
            $lowStock = $row[3];

            if ($expiry->lt($today)) {
                $badges['Expired']++;
            } elseif ($expiry->lte($soon)) {
                $badges['Expiring soon']++;
            } elseif ($quantity <= $lowStock) {
                $badges['Low stock']++;
            } else {
                $badges['OK']++;
            }
        }

        if (! isset($this->command)) {
            return;
        }

        $this->command->info("Loaded template: {$template['name']}");
        $this->command->info(sprintf(
            '  %d categories, %d suppliers, %d ingredients, %d stock records',
            count($categoryIds),
            count($supplierIds),
            count($ingredientIds),
            $recordCount
        ));
        $this->command->info(sprintf(
            '  badges: %d expired / %d expiring soon / %d low stock / %d OK',
            $badges['Expired'],
            $badges['Expiring soon'],
            $badges['Low stock'],
            $badges['OK']
        ));
        $this->command->info('  demo login: demo@cafestock.test / cafestock123');
    }
}
