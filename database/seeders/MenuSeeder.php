<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'nama_menu' => 'Creamy Chicken Pasta',
                'gambar' => 'creamy chicken pasta.jpeg',
                'kategori' => 'Main Course',
                'harga' => 45000,
                'deskripsi' => 'Creamy Chicken Pasta khas Velora.',
            ],
            [
                'nama_menu' => 'Beef Steak',
                'gambar' => 'beef steak.jpeg',
                'kategori' => 'Main Course',
                'harga' => 75000,
                'deskripsi' => 'Beef steak dengan cita rasa spesial.',
            ],
            [
                'nama_menu' => 'Chicken Katsu Rice',
                'gambar' => 'chicken katsu rice.jpeg',
                'kategori' => 'Main Course',
                'harga' => 38000,
                'deskripsi' => 'Chicken katsu disajikan dengan nasi.',
            ],
            [
                'nama_menu' => 'Salmon Teriyaki',
                'gambar' => 'salmon teriyaki.jpeg',
                'kategori' => 'Main Course',
                'harga' => 65000,
                'deskripsi' => 'Salmon dengan saus teriyaki.',
            ],
            [
                'nama_menu' => 'French Fries',
                'gambar' => 'french fries.jpeg',
                'kategori' => 'Snack',
                'harga' => 22000,
                'deskripsi' => 'Kentang goreng renyah.',
            ],
            [
                'nama_menu' => 'BBQ Chicken Wings',
                'gambar' => 'bbqchicken wings.jpeg',
                'kategori' => 'Snack',
                'harga' => 32000,
                'deskripsi' => 'Chicken wings dengan saus BBQ.',
            ],
            [
                'nama_menu' => 'Chocolate Lava Cake',
                'gambar' => 'chocolate lava cake.jpeg',
                'kategori' => 'Dessert',
                'harga' => 28000,
                'deskripsi' => 'Kue cokelat dengan bagian tengah lembut.',
            ],
            [
                'nama_menu' => 'Strawberry Cheesecake',
                'gambar' => 'strawberry cheesecake.jpeg',
                'kategori' => 'Dessert',
                'harga' => 30000,
                'deskripsi' => 'Cheesecake dengan rasa stroberi.',
            ],
            [
                'nama_menu' => 'Matcha Latte',
                'gambar' => 'matcha latte.jpeg',
                'kategori' => 'Beverage',
                'harga' => 25000,
                'deskripsi' => 'Minuman matcha latte.',
            ],
            [
                'nama_menu' => 'Strawberry Milk',
                'gambar' => 'strawberry milk.jpeg',
                'kategori' => 'Beverage',
                'harga' => 23000,
                'deskripsi' => 'Susu rasa stroberi.',
            ],
            [
                'nama_menu' => 'Caramel Latte',
                'gambar' => 'caramel latte.jpeg',
                'kategori' => 'Beverage',
                'harga' => 27000,
                'deskripsi' => 'Kopi latte dengan karamel.',
            ],
            [
                'nama_menu' => 'Fresh Orange Juice',
                'gambar' => 'fresh orange juice.jpeg',
                'kategori' => 'Beverage',
                'harga' => 20000,
                'deskripsi' => 'Jus jeruk segar.',
            ],
            [
                'nama_menu' => 'Nasi Goreng Spesial',
                'gambar' => 'nasi goreng spesial.jpeg',
                'kategori' => 'Main Course',
                'harga' => 25000,
                'deskripsi' => 'Nasi goreng dengan bumbu spesial.',
            ],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->updateOrInsert(
                ['nama_menu' => $menu['nama_menu']],
                [
                    'gambar' => $menu['gambar'],
                    'kategori' => $menu['kategori'],
                    'harga' => $menu['harga'],
                    'deskripsi' => $menu['deskripsi'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
