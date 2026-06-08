<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'User',
            'email'    => 'user@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $electronics = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic devices and accessories',
        ]);

        $furniture = Category::create([
            'name' => 'Furniture',
            'description' => 'Home and office furniture',
        ]);

        $stationery = Category::create([
            'name' => 'Stationery',
            'description' => 'Office and school supplies',
        ]);

        Item::create([
            'name' => 'Laptop ASUS VivoBook',
            'description' => '14-inch laptop with Intel Core i5 processor',
            'price' => 7500000.00,
            'stock' => 10,
            'category_id' => $electronics->id,
        ]);

        Item::create([
            'name' => 'Wireless Mouse Logitech',
            'description' => 'Ergonomic wireless mouse with USB receiver',
            'price' => 250000.00,
            'stock' => 50,
            'category_id' => $electronics->id,
        ]);

        Item::create([
            'name' => 'Office Chair Ergonomic',
            'description' => 'Adjustable ergonomic office chair with lumbar support',
            'price' => 1800000.00,
            'stock' => 15,
            'category_id' => $furniture->id,
        ]);

        Item::create([
            'name' => 'Standing Desk',
            'description' => 'Height-adjustable standing desk 120x60cm',
            'price' => 3200000.00,
            'stock' => 8,
            'category_id' => $furniture->id,
        ]);

        Item::create([
            'name' => 'Ballpoint Pen Pack',
            'description' => 'Pack of 10 blue ballpoint pens',
            'price' => 25000.00,
            'stock' => 200,
            'category_id' => $stationery->id,
        ]);
    }
}
