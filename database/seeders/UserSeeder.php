<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Pemilik Toko',
                'username' => 'owner',
                'email' => 'owner@tokoku.com',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Karyawan Toko',
                'username' => 'employee',
                'email' => 'employee@tokoku.com',
                'password' => Hash::make('employee123'),
                'role' => 'employee',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
} 