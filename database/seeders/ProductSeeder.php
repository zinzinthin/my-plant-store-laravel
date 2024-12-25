<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $products = [
            //seasonal
            [
                'product' => [
                    'name' => 'Tomato',
                    'price' => rand(1, 5) * 1000,
                    'detail' => 'The Tomato plant can grow up to 9 feet tall with soft and hairy stems. It has 5-9 leaflets and the leaves can be 4 to 24 inches long. The flowers on the tomato plant are small, yellow and have five pointed lobes on the corolla.',
                    'in_stock' => 0,

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 2,
                    'size_id' => 1,

                    'collection_id' => 1,
                    'discount_id' => 1,
                    'pre_order' => 1,
                ],
                'images' => $this->getImages('tomatos/smalls/'),
            ],

            [
                'product' => [
                    'name' => 'Tomato',
                    'price' => rand(2, 5) * 1000,
                    'description' => 'Chery Tomato',
                    'detail' => 'The Tomato plant can grow up to 9 feet tall with soft and hairy stems. It has 5-9 leaflets and the leaves can be 4 to 24 inches long. The flowers on the tomato plant are small, yellow and have five pointed lobes on the corolla.',
                    'in_stock' => 0,

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 2,
                    'size_id' => 2,

                    'collection_id' => 1,

                ],
                'images' => $this->getImages('tomatos/mediums/')
            ],

            [
                'product' => [
                    'name' => 'Lime',
                    'price' => rand(10, 20) * 1000,
                    'description' => '',
                    'detail' => "Jasmine blooms in with explosive, tiny, fragrant flower clusters. Grows best in zones 9 - 10 or as an indoor plant",
                    'in_stock' => rand(0, 300),

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 4,
                    'size_id' => 2,

                    'collection_id' => null,
                ],
                'images' => $this->getImages('limes/'),
            ],

            [
                'product' => [
                    'name' => 'Eggplant',
                    'price' => rand(5, 20) * 100,
                    'description' => '',
                    'detail' => $faker->paragraph(5, true),
                    'in_stock' => rand(100, 1000),

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 2,
                    'size_id' => 1,

                    'discount_id' => 1,

                ],
                'images' => $this->getImages('eggplants/blues/'),
            ],

            [
                'product' => [
                    'name' => 'Long Bean',
                    'price' => rand(10, 20) * 1000,
                    'description' => '',
                    'detail' => $faker->paragraph(5, true),
                    'in_stock' => rand(100, 1000),
                    'trending_now' => 1,

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 1,
                    'size_id' => 4,

                    'discount_id' => 2,

                ],
                'images' => $this->getImages('longbeans/whites/'),
            ],
            //water spinach
            [
                'product' => [
                    'name' => 'Water Spinach',
                    'price' => rand(10, 25) * 1000,
                    'detail' => $faker->paragraph(15),
                    'in_stock' => rand(0, 100),
                    'trending_now' => 1,

                    'category_id' => 5,
                    'type_id' => 1,
                    'lifespan_id' => 1,
                    'size_id' => 4,

                    'collection_id' => 1,
                    'pre_order' => 1,
                ],
                'images' => $this->getImages('watergreens/'),
            ],
            //roselle
            [
                'product' => [
                    'name' => 'Roselle',
                    'price' => rand(5, 10) * 1000,
                    'detail' => $faker->paragraph(15),
                    'in_stock' => rand(0, 100),

                    'category_id' => 5,
                    'type_id' => 1,
                    'lifespan_id' => 1,
                    'size_id' => 4,

                    'collection_id' => 1,

                ],
                'images' => $this->getImages('roselles/'),
            ],
            //gourd
            [
                'product' => [
                    'name' => 'Gourd',
                    'price' => rand(5, 10) * 1000,
                    'detail' => $faker->paragraph(15),
                    'in_stock' => rand(0, 100),

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 2,
                    'size_id' => 1,

                    'collection_id' => 1,

                ],
                'images' => $this->getImages('gourds/plants/'),
            ],
            //bitter gourd
            [
                'product' => [
                    'name' => 'Bitter Gourd',
                    'price' => rand(5, 10) * 1000,
                    'detail' => $faker->paragraph(15),
                    'in_stock' => rand(0, 100),

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 1,
                    'size_id' => 1,

                    'collection_id' => 1,

                ],
                'images' => $this->getImages('bittergourds/plants/'),
            ],
            //gourd
            [
                'product' => [
                    'name' => 'Gourd',
                    'price' => rand(5, 10) * 1000,
                    'detail' => $faker->paragraph(15),
                    'in_stock' => rand(0, 100),

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 2,
                    'size_id' => 4,

                    'collection_id' => 1,

                ],
                'images' => $this->getImages('gourds/seeds/'),
            ],
            //bitter gourd
            [
                'product' => [
                    'name' => 'Bitter Gourd',
                    'price' => rand(5, 10) * 1000,
                    'detail' => $faker->paragraph(15),
                    'in_stock' => rand(0, 100),

                    'category_id' => 4,
                    'type_id' => 1,
                    'lifespan_id' => 1,
                    'size_id' => 4,

                    'collection_id' => 1,

                ],
                'images' => $this->getImages('bittergourds/seeds/'),
            ],
            
            //flower
            [
                'product' => [
                    'name' => 'Jasmine',
                    'price' => rand(10, 20) * 1000,
                    'description' => '',
                    'detail' => "Jasmine blooms in with explosive, tiny, fragrant flower clusters. Grows best in zones 9 - 10 or as an indoor plant",
                    'in_stock' => 0,
                    'trending_now' => 1,

                    'category_id' => 1,
                    'type_id' => 2,
                    'lifespan_id' => 4,
                    'size_id' => 2,

                    'collection_id' => null,
                    'discount_id' => 2,
                ],
                'images' => $this->getImages('jasmines/'),
            ],
            [
                'product' => [
                    'name' => 'Rose',
                    'price' => rand(10, 20) * 1000,
                    'description' => 'Yellow Color',
                    'detail' => "yellow rose is a relatively rare houseplant 🌿 that is isn't challenging to grow and needs regular watering to thrive. They do best in long-lasting, direct light ☀️ and should be less than 1 foot from a window. yellow rose likes soil that is well draining.",
                    'in_stock' => rand(0, 10),

                    'category_id' => 1,
                    'type_id' => 2,
                    'lifespan_id' => 4,
                    'size_id' => 2,

                    'collection_id' => 2,

                ],
                'images' => $this->getImages('roses/'),
            ],
            [
                'product' => [
                    'name' => 'Eugenia',
                    'price' => rand(10, 20) * 1000,
                    'description' => '',
                    'detail' => "Eugenia is a glossy leaved shrub or tree, which is often used as a hedge or privacy barrier. It makes an excellent potted plant too.",
                    'in_stock' => rand(0, 100),

                    'category_id' => 1,
                    'type_id' => 2,
                    'lifespan_id' => 4,
                    'size_id' => 1,

                    'collection_id' => 2,
                    'discount_id' => null,

                ],
                'images' => $this->getImages('eugenias/'),
            ],
            [
                'product' => [
                    'name' => 'Gold Mohur',
                    'price' => rand(10, 20) * 1000,
                    'description' => 'Red color',
                    'detail' => "The gold mohar tree is a medium-sized, fast-growing deciduous tree with a clear bole. It's known for its buttresses, which are exposed roots near the trunk that provide additional support.",
                    'in_stock' => rand(0, 15),
                    'trending_now' => 1,

                    'category_id' => 1,
                    'type_id' => 2,
                    'lifespan_id' => 4,
                    'size_id' => 3,

                    'collection_id' => null,
                    'discount_id' => 1,
                    'pre_order' => 0,
                ],
                'images' => $this->getImages('goldmohurs/'),
            ],
            [
                'product' => [
                    'name' => 'Rose',
                    'price' => rand(10, 30) * 1000,
                    'description' => '',
                    'detail' => $faker->paragraph(10, true),
                    'in_stock' => rand(1, 10),

                    'category_id' => 1,
                    'type_id' => 2,
                    'lifespan_id' => 4,
                    'size_id' => 3,

                    'collection_id' => 2,

                ],
                'images' => $this->getImages('roses/reds/'),
            ],
            //long lived
            [
                'product' => [
                    'name' => 'Banana',
                    'price' => rand(10, 15) * 1000,
                    'description' => 'Cavendish banana',
                    'detail' => "Cavendish bananas are the fruits of one of a number of banana cultivars belonging to the Cavendish subgroup of the AAA banana cultivar group. The same term is also used to describe the plants on which the bananas grow.",
                    'in_stock' => rand(0, 100),
                    'trending_now' => 1,

                    'category_id' => 4,
                    'type_id' => 3,
                    'lifespan_id' => 4,
                    'size_id' => 1,

                ],
                'images' => $this->getImages('bananas/'),
            ],
            [
                'product' => [
                    'name' => 'Padauk',
                    'price' => rand(10, 20) * 1000,
                    'description' => 'Hard wood tree | flower',
                    'detail' => "Gumkino flower (Padauk flower) · Padauk Flower  Classic Leather Lace Up Boots For Outdoor ·",
                    'in_stock' => rand(0, 100),

                    'category_id' => 9,
                    'type_id' => 3,
                    'lifespan_id' => 4,
                    'size_id' => 2,

                    'collection_id' => null,
                    'discount_id' => null,
                    'pre_order' => rand(0, 1),
                ],
                'images' => $this->getImages('gumkinos/'),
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

    function getImages($directory)
    {
        $path = 'assets/images/plants/' . $directory;
        $files = scandir(public_path($path));
        $images = array_filter($files, function ($file) {
            return !in_array($file, ['.', '..']) && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']);
        });

        //return image with its directory
        return array_map(function ($image) use ($path) {
            return $path . $image;
        }, $images);
    }
}
