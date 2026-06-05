<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'SEMEN', 'description' => 'Produk semen'],
            ['name' => 'BESI BETON', 'description' => 'Besi beton berbagai ukuran'],
            ['name' => 'CAT', 'description' => 'Cat tembok dan kayu'],
            ['name' => 'PAKU', 'description' => 'Paku berbagai ukuran'],
            ['name' => 'KAYU', 'description' => 'Kayu bangunan'],
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
} 