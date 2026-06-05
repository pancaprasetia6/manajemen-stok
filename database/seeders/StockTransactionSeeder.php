<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockTransaction;
use App\Models\Product;
use App\Models\User;

class StockTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $user = User::where('username', 'owner')->first();
        
        // Data barang masuk
        $stockIns = [
            ['product_id' => 1, 'quantity' => 100, 'description' => 'Restock Semen'],
            ['product_id' => 2, 'quantity' => 50, 'description' => 'Restock Besi'],
            ['product_id' => 3, 'quantity' => 30, 'description' => 'Restock Cat'],
            ['product_id' => 4, 'quantity' => 200, 'description' => 'Restock Paku'],
        ];
        
        foreach ($stockIns as $item) {
            $product = Product::find($item['product_id']);
            $product->updateStock($item['quantity'], 'in', $user->id, $item['description']);
        }
        
        // Data barang keluar
        $stockOuts = [
            ['product_id' => 1, 'quantity' => 50, 'description' => 'Penjualan ke Proyek A'],
            ['product_id' => 2, 'quantity' => 38, 'description' => 'Penjualan ke Proyek B'],
            ['product_id' => 3, 'quantity' => 22, 'description' => 'Penjualan ke Rumah'],
            ['product_id' => 4, 'quantity' => 185, 'description' => 'Penjualan ke Toko'],
        ];
        
        foreach ($stockOuts as $item) {
            $product = Product::find($item['product_id']);
            if ($product->stock >= $item['quantity']) {
                $product->updateStock($item['quantity'], 'out', $user->id, $item['description']);
            }
        }
    }
} 