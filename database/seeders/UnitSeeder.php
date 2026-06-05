<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Kilogram', 'code' => 'kg', 'description' => 'Satuan berat dalam kilogram'],
            ['name' => 'Meter', 'code' => 'm', 'description' => 'Satuan panjang dalam meter'],
            ['name' => 'Biji', 'code' => 'pcs', 'description' => 'Satuan hitung per biji'],
            ['name' => 'Unit', 'code' => 'unit', 'description' => 'Satuan unit'],
            ['name' => 'Liter', 'code' => 'L', 'description' => 'Satuan volume dalam liter'],
            ['name' => 'Sak', 'code' => 'sak', 'description' => 'Satuan per sak'],
            ['name' => 'Dus', 'code' => 'dus', 'description' => 'Satuan per dus'],
        ];
        
        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}