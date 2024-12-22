<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $products = [
            [
                'product' => [
                    'name' => 'Tomato',
                    'price' => rand(1, 100) * 1000,
                    'description' => 'The Tomato plant can grow up to 9 feet tall with soft and hairy stems. It has 5-9 leaflets and the leaves can be 4 to 24 inches long. The flowers on the tomato plant are small, yellow and have five pointed lobes on the corolla.',
                    'in_stock' => rand(0, 100),

                    'category_id' => 4,
                    'type_id' => 2,
                    'lifespan_id' => 2,
                    'size_id' => 2,

                    'collection_id' => 1,
                    'discount_id' => 1,
                ],
                'images' => [
                    'assets/images/plants/tomato-fruit.jpeg',
                    'assets/images/plants/tomato1.webp',
                    'assets/images/plants/tomato2.jpg',
                    'assets/images/plants/tomato3.webp',
                ],
            ],

        ];
        foreach ($products as $data) {
            $product = Product::factory()->create($data['product']);
            foreach ($data['images'] as $image) {
                ProductImage::factory()->create([
                    'image_url' => $image,
                    'product_id' => $product->id,
                ]);
            }
        }
    }
}
