<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Part;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $categories = [];
            foreach (['Brakes', 'Filters', 'Ignition'] as $name) {
                $categories[$name] = Category::firstOrCreate(['name' => $name]);
            }

            $suppliers = [];
            foreach ([
                'Bosch' => 'sales@bosch.example',
                'Brembo' => 'sales@brembo.example',
                'Bilstein' => 'sales@bilstein.example',
                'Eibach' => 'sales@eibach.example',
                'Mann Filter' => 'sales@mann.example',
            ] as $name => $email) {
                $suppliers[$name] = Supplier::firstOrCreate(['email' => $email], ['name' => $name]);
            }

            // SKU, part name, category, supplier, price, quantity, minimum stock
            $parts = [
                ['BRK-101', 'Front Brake Pads', 'Brakes', 'Brembo', '48.50', 2, 6],
                ['FLT-204', 'Oil Filter', 'Filters', 'Mann Filter', '12.00', 8, 4],
                ['FLT-305', 'Air Filter', 'Filters', 'Mann Filter', '19.90', 5, 5],
                ['SPK-401', 'Spark Plug', 'Ignition', 'Bosch', '8.50', 0, 10],
            ];

            foreach ($parts as [$sku, $name, $category, $supplier, $price, $quantity, $minimum]) {
                Part::firstOrCreate(['sku' => $sku], [
                    'name' => $name,
                    'category_id' => $categories[$category]->id,
                    'supplier_id' => $suppliers[$supplier]->id,
                    'price' => $price,
                    'quantity' => $quantity,
                    'minimum_stock' => $minimum,
                ]);
            }
        });
    }
}
