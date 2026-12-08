<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class FashionSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Atasan',
            'Bawahan',
            'Dress',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate([
                'name' => $name,
            ]);
        }

        $products = [
            [
                'name' => 'Kaos Polos',
                'category' => 'Atasan',
                'size' => 'M',
                'color' => 'Hitam',
                'price' => 75000,
                'stock' => 20,
            ],
            [
                'name' => 'Kemeja Flanel',
                'category' => 'Atasan',
                'size' => 'L',
                'color' => 'Merah',
                'price' => 150000,
                'stock' => 10,
            ],
            [
                'name' => 'Celana Jeans',
                'category' => 'Bawahan',
                'size' => '32',
                'color' => 'Biru',
                'price' => 200000,
                'stock' => 15,
            ],
            [
                'name' => 'Rok Plisket',
                'category' => 'Bawahan',
                'size' => 'M',
                'color' => 'Cokelat',
                'price' => 120000,
                'stock' => 12,
            ],
            [
                'name' => 'Dress Floral',
                'category' => 'Dress',
                'size' => 'M',
                'color' => 'Putih',
                'price' => 175000,
                'stock' => 8,
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category'])->firstOrFail();

            Product::firstOrCreate(
                [
                    'name' => $item['name'],
                    'category_id' => $category->id,
                    'size' => $item['size'],
                    'color' => $item['color'],
                ],
                [
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                ]
            );
        }
    }
}