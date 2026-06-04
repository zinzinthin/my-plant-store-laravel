<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Http\Requests\ProductRequest;
use App\Services\ProductService;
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
                'tags' => [2, 4, 6],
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
                'images' => $this->getImages('tomatos/mediums/'),
                'tags' => [2, 4, 6],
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
                'tags' => [2, 4, 6],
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
                'tags' => [6,],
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
                'tags' => [1,8],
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
                'tags' => [1,7],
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
                'tags' => [2,4,7],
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
                'tags' => [1,6],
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
                'tags' => [1,6,10,],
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
                'tags' => [1,11],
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
                'tags' => [1,10,11],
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
                'tags' => [1,9,12,],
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
                'tags' => [1,9],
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
                'tags' => [],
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
                'tags' => [],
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
                'tags' => [9],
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
                'tags' => [],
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
                'tags' => [],
            ],

        ];
        $service = app(ProductService::class);

        foreach ($products as $data) {
            // Build payload matching ProductRequest expectations (localized arrays)
            $name = $data['product']['name'] ?? null;
            $payload = [
                'slug' => $data['product']['slug'] ?? null,
                'name' => is_array($name) ? $name : ['en' => $name],
                'price' => $data['product']['price'] ?? 0,
                'description' => isset($data['product']['description']) ? ['en' => $data['product']['description']] : null,
                'detail' => isset($data['product']['detail']) ? ['en' => $data['product']['detail']] : null,
                'in_stock' => $data['product']['in_stock'] ?? 0,
                'pre_order' => $data['product']['pre_order'] ?? 0,
                'trending_now' => $data['product']['trending_now'] ?? 0,
                'status' => $data['product']['status'] ?? 0,
                'category_id' => $data['product']['category_id'] ?? null,
                'type_id' => $data['product']['type_id'] ?? null,
                'lifespan_id' => $data['product']['lifespan_id'] ?? null,
                'size_id' => $data['product']['size_id'] ?? null,
                'collection_id' => $data['product']['collection_id'] ?? null,
                'discount_id' => $data['product']['discount_id'] ?? null,
                'tags' => $data['tags'] ?? [],
            ];

            // Ensure slug is present (ProductRequest requires it)
                if (empty($payload['slug'])) {
                    $base = \Illuminate\Support\Str::slug($payload['name']['en'] ?? uniqid('product-'));
                    $slug = $base;
                    $i = 1;
                    while (\App\Models\Product::where('slug', $slug)->exists()) {
                        $slug = $base . '-' . $i++;
                    }
                    $payload['slug'] = $slug;
                }

            // Only include collection_id and discount_id when records exist
            if (!empty($payload['collection_id']) && !\App\Models\Collection::where('id', $payload['collection_id'])->exists()) {
                $payload['collection_id'] = null;
            }
            if (!empty($payload['discount_id']) && !\App\Models\Discount::where('id', $payload['discount_id'])->exists()) {
                $payload['discount_id'] = null;
            }

            // Skip products if required foreign keys don't exist to avoid validation errors
            $requiredModels = [
                'category_id' => \App\Models\Category::class,
                'type_id' => \App\Models\Type::class,
                'lifespan_id' => \App\Models\Lifespan::class,
                'size_id' => \App\Models\Size::class,
            ];
            $missing = false;
            foreach ($requiredModels as $key => $model) {
                $val = $payload[$key] ?? null;
                if (empty($val) || !$model::where('id', $val)->exists()) {
                    $missing = true;
                    break;
                }
            }
            if ($missing) {
                continue;
            }

            $req = ProductRequest::create('/', 'POST', $payload);
            $req->setContainer(app());
            $req->setRedirector(app(\Illuminate\Routing\Redirector::class));
            $req->validateResolved();

            $validated = $req->validated();
            $tags = $validated['tags'] ?? [];
            unset($validated['tags']);

            $product = $service->create($validated);

            if (!empty($tags) && is_array($tags)) {
                $product->tags()->sync($tags);
            }

            // product images
            foreach ($data['images'] as $image) {
                ProductImage::create([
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
