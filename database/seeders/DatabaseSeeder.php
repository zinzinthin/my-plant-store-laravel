<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductType;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $types = [
            [
                'name' => 'Flower',
                'description' => "",
              ],
              [
                'name' => 'Annual',
                'description' => "plants that take one season of lifetime"
              ],
              [
                'name' => 'Penerrial',
                'description' => 'plants that live long time'
              ],
            ];

        foreach($types as $type){
            ProductType::factory()->create($type);
        }

        $categories = [
          [
            'name' => 'Flower',
            'logo' => 'assets/images/icons/flower.jpeg',
            'parent_id' => null,
          ],
          [
            'name' => 'Seeds',
            'logo' => 'assets/images/icons/rice.png',
            'parent_id' => null,
          ],
          [
            'name' => 'Vegetables',
            'logo' => 'assets/images/icons/vegetable.webp',
            'parent_id' => null,
          ],
          [
            'name' => 'Fruits',
            'logo' => 'assets/images/icons/fruit.png',
            'parent_id' => '3',
          ],
          [
            'name' => 'Leafy greens',
            'logo' => 'assets/images/icons/leaf.webp',
            'parent_id' => '3',
          ],
          [
            'name' => 'Trees',
            'logo' => 'assets/images/icons/trees.png',
            'parent_id' => null,
          ],
          [
            'name' => 'Drupes',
            'logo' => 'assets/images/icons/mango.jpeg',
            'parent_id' => '6',
          ],
          [
            'name' => 'Timber',
            'logo' => 'assets/images/icons/trees.jpeg',
            'parent_id' => '6',
          ],
          [
            'name' => 'Hardwoods',
            'logo' => 'assets/images/icons/hardwood.jpeg',
            'parent_id' => '8',
          ],
          [
            'name' => 'Softwoods',
            'logo' => 'assets/images/icons/softwood.jpeg',
            'parent_id' => '8',
          ],
        ];

        foreach($categories as $category){
          Category::factory()->create($category);
        }

        Product::factory()->count(50)->create();

        ProductImage::factory()->count(100)->create();

             
    }
}
