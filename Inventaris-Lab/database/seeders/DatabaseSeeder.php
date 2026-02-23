<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Student
        User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@siswa.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);

        // Create Categories
        $categories = [
            'Laptop',
            'Kamera',
            'Lighting',
            'Audio',
            'Aksesoris',
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create(['name' => $category]);
        }

        // Create Items
        $laptopCat = \App\Models\Category::where('name', 'Laptop')->first();
        $kameraCat = \App\Models\Category::where('name', 'Kamera')->first();

        \App\Models\Item::create([
            'category_id' => $laptopCat->id,
            'name' => 'MacBook Pro M1',
            'brand' => 'Apple',
            'stock' => 5,
            'image' => null,
        ]);

        \App\Models\Item::create([
            'category_id' => $laptopCat->id,
            'name' => 'ASUS ROG Zephyrus',
            'brand' => 'ASUS',
            'stock' => 3,
            'image' => null,
        ]);

        \App\Models\Item::create([
            'category_id' => $kameraCat->id,
            'name' => 'Sony A7III',
            'brand' => 'Sony',
            'stock' => 2,
            'image' => null,
        ]);

        \App\Models\Item::create([
            'category_id' => $kameraCat->id,
            'name' => 'Lens 24-70mm GM',
            'brand' => 'Sony',
            'stock' => 4,
            'image' => null,
        ]);

        // Add more dummy items
        for ($i = 1; $i <= 6; $i++) {
            \App\Models\Item::create([
                'category_id' => \App\Models\Category::inRandomOrder()->first()->id,
                'name' => 'Barang Dummy ' . $i,
                'brand' => 'Generic',
                'stock' => rand(1, 10),
                'image' => null,
            ]);
        }
    }
}
