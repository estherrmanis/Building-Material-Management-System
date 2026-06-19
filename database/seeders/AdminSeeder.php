<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokobangunanjwp.com'],
            [
                'name' => 'Admin Toko Bangunan Jwp',
                'password' => Hash::make('password123'),
            ]
        );

        Category::create(['name' => 'Besi Beton']);
        Category::create(['name' => 'Baja Ringan']);
        Category::create(['name' => 'Pipa Besi']);

        Product::create([
            'category_id' => 1,
            'code' => 'BJ-001',
            'name' => 'Besi Beton 10 mm',
            'unit' => 'batang',
            'stock' => 25,
            'minimum_stock' => 10,
        ]);
    }
}