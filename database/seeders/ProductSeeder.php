<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $semen = Category::where('name', 'SEMEN')->first();
        $besi = Category::where('name', 'BESI BETON')->first();
        $cat = Category::where('name', 'CAT')->first();
        $paku = Category::where('name', 'PAKU')->first();
        
        $products = [
            [
                'name' => 'Semen Gresik 50kg',
                'code' => 'SMN001',
                'category_id' => $semen->id,
                'stock' => 50,
                'min_stock' => 10,
                'purchase_price' => 50000,
                'selling_price' => 65000,
            ],
            [
                'name' => 'Besi Beton 10mm',
                'code' => 'BSI001',
                'category_id' => $besi->id,
                'stock' => 100,
                'min_stock' => 20,
                'purchase_price' => 85000,
                'selling_price' => 100000,
            ],
            [
                'name' => 'Cat Avitex Putih 5kg',
                'code' => 'CAT001',
                'category_id' => $cat->id,
                'stock' => 30,
                'min_stock' => 5,
                'purchase_price' => 75000,
                'selling_price' => 95000,
            ],
            [
                'name' => 'Paku Kayu 3 inch',
                'code' => 'PKU001',
                'category_id' => $paku->id,
                'stock' => 200,
                'min_stock' => 50,
                'purchase_price' => 15000,
                'selling_price' => 25000,
            ],
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }
    }
} 