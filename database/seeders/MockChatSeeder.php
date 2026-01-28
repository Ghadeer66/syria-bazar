<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Image;
use Modules\Products\Models\Product;
use Modules\Categories\Models\Category;
use Illuminate\Support\Facades\Hash;

class MockChatSeeder extends Seeder
{
    public function run(): void
    {
        // Create Categories
        $electronics = Category::firstOrCreate(['slug' => 'electronics'], ['name' => 'Electronics', 'is_active' => true]);
        $sports = Category::firstOrCreate(['slug' => 'sports'], ['name' => 'Sports', 'is_active' => true]);
        $home = Category::firstOrCreate(['slug' => 'home-garden'], ['name' => 'Home & Garden', 'is_active' => true]);
        $fashion = Category::firstOrCreate(['slug' => 'fashion'], ['name' => 'Fashion', 'is_active' => true]);

        $categoryMap = [
            1 => [$electronics->id],
            2 => [$electronics->id],
            3 => [$sports->id],
            4 => [$home->id],
            5 => [$fashion->id],
            6 => [$electronics->id],
        ];

        // Create Owners (101-106)
        $ownerNames = [
            101 => 'Alice Tech',
            102 => 'Vintage Collector',
            103 => 'Sporty Store',
            104 => 'Green Thumb',
            105 => 'Timeless Style',
            106 => 'Gamer Gear',
        ];

        foreach ($ownerNames as $id => $name) {
            User::updateOrCreate(
                ['id' => $id],
                [
                    'name' => $name,
                    'email' => strtolower(str_replace(' ', '.', $name)) . '@example.com',
                    'password' => Hash::make('password'),
                ]
            );
        }

        // Create Products (1-6)
        $productData = [
            1 => ['name' => 'Wireless Headphones', 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=2070&auto=format&fit=crop'],
            2 => ['name' => 'Vintage Camera', 'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1964&auto=format&fit=crop'],
            3 => ['name' => 'Running Shoes', 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=2070&auto=format&fit=crop'],
            4 => ['name' => 'Garden Tools Set', 'image' => 'https://images.unsplash.com/photo-1416870230247-d0613a5d847b?q=80&w=2070&auto=format&fit=crop'],
            5 => ['name' => 'Minimalist Watch', 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1999&auto=format&fit=crop'],
            6 => ['name' => 'Gaming Mouse', 'image' => 'https://images.unsplash.com/photo-1527734658528-944368599564?q=80&w=2070&auto=format&fit=crop'],
        ];

        foreach ($productData as $id => $data) {
            $product = Product::updateOrCreate(
                ['id' => $id],
                [
                    'name' => $data['name'],
                    'slug' => strtolower(str_replace(' ', '-', $data['name'])),
                    'price' => rand(20, 200),
                    'user_id' => 100 + $id, // owner_id
                    'status' => 'published',
                    'stock' => 10,
                ]
            );

            // Attach Categories
            $product->categories()->sync($categoryMap[$id]);

            // Create and Attach Image
            $image = Image::create([
                'url' => $data['image'],
                'alt_text' => $data['name'],
            ]);
            $product->images()->sync([$image->id]);
        }

        // Ensure a test user exists
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );
    }
}
